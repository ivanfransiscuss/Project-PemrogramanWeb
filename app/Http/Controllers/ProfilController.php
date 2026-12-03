<?php

namespace App\Http\Controllers;

use App\Models\ProfilDosen;
use App\Models\ProfilMahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function edit()
    {
        $user = Auth::user();

        $profil = $user->role === 'dosen'
            ? $user->profilDosen
            : $user->profilMahasiswa;

        $profilBelumLengkap = $profil === null;

        return view('profil.edit', [
            'user' => $user,
            'profil' => $profil,
            'profilBelumLengkap' => $profilBelumLengkap,
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $profil = $user->role === 'dosen'
            ? $user->profilDosen
            : $user->profilMahasiswa;

        $profilBelumLengkap = $profil === null;

        $aturanEmail = [
            'required',
            'string',
            'email',
            'max:255',
            Rule::unique('users', 'email')->ignore($user->id),
            function (string $attribute, mixed $value, \Closure $fail) use ($user) {
                $email = strtolower(trim((string) $value));

                if ($user->role === 'mahasiswa' && ! str_ends_with($email, '@mahasiswa.upnvj.ac.id')) {
                    $fail('Email mahasiswa wajib menggunakan domain @mahasiswa.upnvj.ac.id.');
                }

                if ($user->role === 'dosen' && (! str_ends_with($email, '@upnvj.ac.id') || str_ends_with($email, '@mahasiswa.upnvj.ac.id'))) {
                    $fail('Email dosen wajib menggunakan domain @upnvj.ac.id dan bukan @mahasiswa.upnvj.ac.id.');
                }
            },
        ];

        $aturan = [
            'name' => ['required', 'string', 'max:100'],
            'email' => $aturanEmail,
        ];

        if ($user->role === 'dosen') {
            $aturanNidn = Rule::unique('profil_dosen', 'nidn');
            if ($profil) {
                $aturanNidn->ignore($profil->id);
            }

            $aturan['nidn'] = ['required', 'string', 'max:20', $aturanNidn];
            $aturan['bidang_keahlian'] = ['required', 'string', 'max:255'];
            $aturan['kuota_bimbingan'] = ['required', 'integer', 'min:1', 'max:50'];
        } else {
            $aturanNim = Rule::unique('profil_mahasiswa', 'nim');
            if ($profil) {
                $aturanNim->ignore($profil->id);
            }

            $aturan['nim'] = ['required', 'string', 'max:15', $aturanNim];
            $aturan['prodi'] = ['required', 'string', 'max:100'];
            $aturan['angkatan'] = ['required', 'integer', 'min:2000', 'max:' . (date('Y') + 1)];
            $aturan['minat_bidang'] = ['nullable', 'string', 'max:255'];
            $aturan['no_hp'] = ['nullable', 'string', 'max:20'];
        }

        $data = $request->validate($aturan, [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah digunakan oleh akun lain.',
            'nidn.required' => 'NIDN wajib diisi.',
            'nidn.max' => 'NIDN maksimal 20 karakter.',
            'nidn.unique' => 'NIDN tersebut sudah terdaftar pada akun dosen lain.',
            'bidang_keahlian.required' => 'Bidang keahlian wajib diisi.',
            'bidang_keahlian.max' => 'Bidang keahlian maksimal 255 karakter.',
            'kuota_bimbingan.required' => 'Kuota bimbingan wajib diisi.',
            'kuota_bimbingan.integer' => 'Kuota bimbingan harus berupa angka.',
            'kuota_bimbingan.min' => 'Kuota bimbingan minimal 1 kelompok.',
            'kuota_bimbingan.max' => 'Kuota bimbingan maksimal 50 kelompok.',
            'nim.required' => 'NIM wajib diisi.',
            'nim.max' => 'NIM maksimal 15 karakter.',
            'nim.unique' => 'NIM tersebut sudah terdaftar pada akun mahasiswa lain.',
            'prodi.required' => 'Program studi wajib diisi.',
            'prodi.max' => 'Program studi maksimal 100 karakter.',
            'angkatan.required' => 'Tahun angkatan wajib diisi.',
            'angkatan.integer' => 'Tahun angkatan harus berupa angka.',
            'angkatan.min' => 'Tahun angkatan tidak valid.',
            'angkatan.max' => 'Tahun angkatan melebihi batas yang diizinkan.',
            'minat_bidang.max' => 'Minat bidang maksimal 255 karakter.',
            'no_hp.max' => 'Nomor HP maksimal 20 karakter.',
        ]);

        DB::transaction(function () use ($user, $data) {
            $user->update([
                'name' => trim($data['name']),
                'email' => strtolower(trim($data['email'])),
            ]);

            if ($user->role === 'dosen') {
                ProfilDosen::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'nidn' => trim($data['nidn']),
                        'bidang_keahlian' => trim($data['bidang_keahlian']),
                        'kuota_bimbingan' => (int) $data['kuota_bimbingan'],
                    ]
                );
            } else {
                ProfilMahasiswa::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'nim' => trim($data['nim']),
                        'prodi' => trim($data['prodi']),
                        'angkatan' => (int) $data['angkatan'],
                        'minat_bidang' => filled($data['minat_bidang'] ?? null) ? trim($data['minat_bidang']) : null,
                        'no_hp' => filled($data['no_hp'] ?? null) ? trim($data['no_hp']) : null,
                    ]
                );
            }
        });

        $pesan = $profilBelumLengkap
            ? 'Biodata awal berhasil disimpan. Anda kini siap menggunakan layanan PKM Center.'
            : 'Perubahan profil berhasil disimpan.';

        return redirect()->route('profil.edit')->with('sukses', $pesan);
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate(
            [
                'current_password' => ['required', 'current_password'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ],
            [
                'current_password.required' => 'Kata sandi saat ini wajib diisi.',
                'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
                'password.required' => 'Kata sandi baru wajib diisi.',
                'password.min' => 'Kata sandi baru minimal 8 karakter.',
                'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            ]
        );

        // Model User sudah memiliki cast 'password' => 'hashed', sehingga otomatis di-hash saat update()
        Auth::user()->update([
            'password' => $data['password'],
        ]);

        return redirect()->route('profil.edit')
            ->with('sukses', 'Kata sandi berhasil diperbarui.');
    }

    public function faq()
    {
        $daftarFaq = [
            [
                'pertanyaan' => 'Siapa saja yang dapat mendaftar dan masuk ke PKM Center FIK UPNVJ?',
                'jawaban' => 'Aplikasi ini diperuntukkan bagi sivitas akademika FIK UPNVJ dengan email kampus resmi. Mahasiswa wajib mendaftar menggunakan email berakhiran @mahasiswa.upnvj.ac.id, sedangkan Dosen Pembimbing wajib menggunakan email berakhiran @upnvj.ac.id.',
            ],
            [
                'pertanyaan' => 'Mengapa saya diarahkan ke halaman Edit Profil setelah pertama kali masuk?',
                'jawaban' => 'Saat baru mendaftar, akun Anda baru menyimpan nama, email, peran, dan kata sandi. Anda perlu melengkapi biodata awal (NIM, Program Studi, Angkatan untuk mahasiswa; atau NIDN, Bidang Keahlian, Kuota Bimbingan untuk dosen) agar data Anda tampil lengkap di kelompok dan direktori dosen.',
            ],
            [
                'pertanyaan' => 'Bagaimana cara mencari anggota tim atau bergabung ke kelompok PKM?',
                'jawaban' => 'Mahasiswa dapat membuka menu Kelompok & To-Do (PKM Match) untuk melihat papan pencarian anggota, membuat kelompok baru beserta skema PKM dan deskripsi kebutuhannya, atau mengajukan permintaan bergabung ke kelompok yang masih terbuka.',
            ],
            [
                'pertanyaan' => 'Apa fungsi fitur To-Do List pada modul kelompok?',
                'jawaban' => 'To-Do List membantu tim mencatat daftar tugas penyusunan proposal PKM (seperti latar belakang, tinjauan pustaka, anggaran biaya, dan tenggat waktu) serta menandai tugas yang sudah selesai sebelum proposal dikumpulkan.',
            ],
            [
                'pertanyaan' => 'Bagaimana alur pengajuan judul dan dosen pembimbing?',
                'jawaban' => 'Kelompok mahasiswa dapat menelusuri keahlian dan sisa kuota pembimbing di menu Direktori Dosen & Pengajuan, lalu mengirimkan judul proposal beserta abstrak singkat. Satu kelompok hanya dapat mengajukan satu pengajuan aktif ke dosen yang sama, dan dosen dapat menyetujui atau menolak beserta catatan.',
            ],
            [
                'pertanyaan' => 'Bagaimana cara mengatur dan memesan jadwal bimbingan?',
                'jawaban' => 'Dosen membuka slot waktu kosong bimbingan (metode online atau offline beserta tautan/lokasi) melalui menu Jadwal Bimbingan. Setelah itu, ketua kelompok mahasiswa dapat memilih slot yang masih tersedia pada menu Jadwal & Booking Bimbingan untuk menunggu persetujuan dosen.',
            ],
            [
                'pertanyaan' => 'Di mana saya dapat mengunduh template proposal dan mencatat revisi bimbingan?',
                'jawaban' => 'Template proposal dan contoh proposal tahun sebelumnya tersedia pada halaman Repositori PKM. Setiap pertemuan bimbingan antara mahasiswa dan dosen juga dicatat secara terstruktur pada halaman Logbook Bimbingan lengkap dengan status tinjauan dan berkas revisi.',
            ],
        ];

        return view('faq', ['daftarFaq' => $daftarFaq]);
    }
}
