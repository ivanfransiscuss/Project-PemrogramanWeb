<?php

namespace Database\Seeders;

use App\Models\AnggotaKelompok;
use App\Models\Kelompok;
use App\Models\Postingan;
use App\Models\Todo;
use App\Models\User;
use App\Support\PkmData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class KelompokSeeder extends Seeder
{
    // Syarat dosen: minimal 40 baris di tabel kelompok
    private const TARGET_KELOMPOK = 40;

    // Kelompok dari data asli dibentuk per 3 orang (tim PKM 3-5 mahasiswa)
    private const UKURAN_KELOMPOK = 3;

    // 5 akun pertama (tim) tidak dimasukkan kelompok supaya fitur buat/gabung bisa dites
    private const LEWATI_AKUN_AWAL = 5;

    private const KEBUTUHAN = [
        'Mencari anggota yang paham analisis data dan visualisasi.',
        'Butuh anggota dengan kemampuan menulis proposal dan karya tulis ilmiah.',
        'Mencari anggota yang bisa membuat prototipe dan desain antarmuka.',
        'Butuh anggota yang paham statistika dan pengolahan data survei.',
        'Mencari anggota yang aktif berkomunikasi dengan mitra dan masyarakat.',
    ];

    public function run(): void
    {
        $skema = PkmData::kodeSkema();

        $idDosen = User::where('role', 'dosen')->orderBy('id')->pluck('id')->values();

        // Data asli: mahasiswa dari UserProfilSeeder (akun pelengkap demo.* tidak ikut)
        $mahasiswa = User::where('role', 'mahasiswa')
            ->where('email', 'not like', 'demo.%')
            ->orderBy('id')
            ->get()
            ->slice(self::LEWATI_AKUN_AWAL)
            ->values();

        $nomor = 0;

        // 1) Kelompok dari mahasiswa asli
        foreach ($mahasiswa->chunk(self::UKURAN_KELOMPOK) as $isi) {
            if ($isi->count() < self::UKURAN_KELOMPOK || $nomor >= self::TARGET_KELOMPOK) {
                break;
            }

            $nomor++;
            $anggota = $isi->values();
            $ketua = $anggota->first();

            $kelompok = $this->buatKelompok(
                $nomor,
                $ketua,
                $skema,
                $idDosen,
                $nomor % 3 === 0 ? 'ditutup' : 'terbuka'
            );

            foreach ($anggota as $i => $user) {
                AnggotaKelompok::firstOrCreate(
                    ['kelompok_id' => $kelompok->id, 'user_id' => $user->id],
                    [
                        'peran_anggota' => $i === 0 ? 'ketua' : 'anggota',
                        'status_bergabung' => 'diterima',
                    ]
                );
            }

            $this->isiChecklist($kelompok, $nomor);
        }

        // 2) Pelengkap sampai target: kelompok yang sedang mencari anggota
        while ($nomor < self::TARGET_KELOMPOK) {
            $nomor++;

            $ketua = User::firstOrCreate(
                ['email' => "demo.{$nomor}@mahasiswa.upnvj.ac.id"],
                ['name' => "Calon Ketua {$nomor}", 'password' => 'password123', 'role' => 'mahasiswa']
            );

            $kelompok = $this->buatKelompok($nomor, $ketua, $skema, $idDosen, 'terbuka');

            AnggotaKelompok::firstOrCreate(
                ['kelompok_id' => $kelompok->id, 'user_id' => $ketua->id],
                ['peran_anggota' => 'ketua', 'status_bergabung' => 'diterima']
            );

            $this->isiChecklist($kelompok, $nomor);

            Postingan::firstOrCreate(
                ['kelompok_id' => $kelompok->id, 'tipe' => 'cari_anggota'],
                [
                    'user_id' => $ketua->id,
                    'skema_pkm' => $kelompok->skema_pkm,
                    'isi' => "Kelompok {$kelompok->nama_kelompok} ({$kelompok->skema_pkm}) sedang mencari anggota. " . $kelompok->deskripsi_kebutuhan,
                    'status' => 'aktif',
                ]
            );
        }
    }

    private function buatKelompok(int $nomor, User $ketua, array $skema, Collection $idDosen, string $status): Kelompok
    {
        return Kelompok::firstOrCreate(
            ['nama_kelompok' => "Kelompok PKM {$nomor}"],
            [
                'skema_pkm' => $skema[($nomor - 1) % count($skema)],
                'deskripsi_kebutuhan' => self::KEBUTUHAN[($nomor - 1) % count(self::KEBUTUHAN)],
                'ketua_id' => $ketua->id,
                'dosen_pembimbing_id' => ($idDosen->isNotEmpty() && $nomor % 3 !== 0)
                    ? $idDosen[($nomor - 1) % $idDosen->count()]
                    : null,
                'status_rekrutmen' => $status,
            ]
        );
    }

    // Checklist umum PKM untuk tiap kelompok, sebagian sudah dicentang supaya variatif
    private function isiChecklist(Kelompok $kelompok, int $nomor): void
    {
        $urutan = 0;

        foreach (PkmData::CHECKLIST as $kategori => $daftar) {
            foreach ($daftar as $judul) {
                Todo::firstOrCreate(
                    ['kelompok_id' => $kelompok->id, 'judul_tugas' => $judul],
                    [
                        'kategori' => $kategori,
                        'is_selesai' => $urutan < ($nomor % 12),
                        'tenggat_waktu' => null,
                    ]
                );
                $urutan++;
            }
        }
    }
}
