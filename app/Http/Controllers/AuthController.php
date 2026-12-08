<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $kredensial = $request->validate(
            [
                'email' => [
                    'required',
                    'email',
                    function (string $attribute, mixed $value, \Closure $fail) {
                        $email = strtolower(trim((string) $value));

                        if (! str_ends_with($email, '@mahasiswa.upnvj.ac.id') && ! str_ends_with($email, '@upnvj.ac.id')) {
                            $fail('Akses masuk khusus menggunakan email resmi UPNVJ (@mahasiswa.upnvj.ac.id atau @upnvj.ac.id).');
                        }
                    },
                ],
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
