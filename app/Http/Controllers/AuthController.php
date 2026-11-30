<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate(
            [
                'role' => ['required', 'in:mahasiswa,dosen'],
                'name' => ['required', 'string', 'max:100'],
                'email' => [
                    'required',
                    'string',
                    'email',
                    'max:255',
                    'unique:users,email',
                    function (string $attribute, mixed $value, \Closure $fail) use ($request) {
                        $email = strtolower(trim((string) $value));
                        $role = $request->input('role');

                        if ($role === 'mahasiswa' && ! str_ends_with($email, '@mahasiswa.upnvj.ac.id')) {
                            $fail('Email mahasiswa wajib menggunakan domain @mahasiswa.upnvj.ac.id.');
                        }

                        if ($role === 'dosen' && (! str_ends_with($email, '@upnvj.ac.id') || str_ends_with($email, '@mahasiswa.upnvj.ac.id'))) {
                            $fail('Email dosen wajib menggunakan domain @upnvj.ac.id dan bukan @mahasiswa.upnvj.ac.id.');
                        }
                    },
                ],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ],
            [
                'role.required' => 'Peran pengguna wajib dipilih.',
                'role.in' => 'Peran hanya boleh mahasiswa atau dosen.',
                'name.required' => 'Nama lengkap wajib diisi.',
                'name.max' => 'Nama lengkap maksimal 100 karakter.',
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email ini sudah terdaftar.',
                'password.required' => 'Kata sandi wajib diisi.',
                'password.min' => 'Kata sandi minimal 8 karakter.',
                'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            ]
        );

        // Model User sudah memiliki cast 'password' => 'hashed', sehingga otomatis di-hash saat create()
        User::create([
            'name' => $data['name'],
            'email' => strtolower(trim($data['email'])),
            'password' => $data['password'],
            'role' => $data['role'],
        ]);

        return redirect()->route('login')
            ->with('sukses', 'Pendaftaran berhasil. Silakan masuk menggunakan akun Anda.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $kredensial = $request->validate(
            [
                'email' => ['required', 'email'],
                'password' => ['required'],
            ],
            [
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'password.required' => 'Kata sandi wajib diisi.',
            ]
        );

        $kredensial['email'] = strtolower(trim($kredensial['email']));

        if (! Auth::attempt($kredensial)) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi yang Anda masukkan salah.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = Auth::user();
        $profilLengkap = $user->role === 'dosen'
            ? $user->profilDosen()->exists()
            : $user->profilMahasiswa()->exists();

        if (! $profilLengkap && Route::has('profil.edit')) {
            return redirect()->route('profil.edit')
                ->with('sukses', 'Berhasil masuk. Silakan lengkapi biodata Anda terlebih dahulu.');
        }

        if (Route::has('dashboard')) {
            return redirect()->intended(route('dashboard'));
        }

        return redirect()->intended(route('beranda.sementara'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('sukses', 'Anda telah keluar dari aplikasi.');
    }
}
