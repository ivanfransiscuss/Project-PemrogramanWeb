<?php

namespace Database\Seeders;

use App\Models\AnggotaKelompok;
use App\Models\Kelompok;
use App\Models\Postingan;
use App\Models\Todo;
use App\Models\User;
use App\Support\PkmData;
use Illuminate\Database\Seeder;

class KelompokSeeder extends Seeder
{
    // Syarat dosen: minimal 40 baris di tabel kelompok
    private const TARGET_KELOMPOK = 40;

    // Tim PKM 3-5 mahasiswa
    private const MAKS_ANGGOTA = 5;

    // NIM akun tim. Selama mahasiswa lain cukup, akun ini tidak dimasukkan kelompok
    // supaya fitur buat kelompok dan ajukan gabung masih bisa dites.
    private const NIM_TIM = ['2510514014', '2510514006', '2510514008', '2510514015', '2510514017'];

    private const SARAN_KEAHLIAN = [
        'analisis data dan visualisasi',
        'penulisan proposal dan karya tulis ilmiah',
        'desain antarmuka dan prototipe',
        'statistika dan pengolahan data survei',
        'komunikasi dengan mitra dan masyarakat',
    ];

    // Seeder ini TIDAK membuat user. Semua ketua dan anggota diambil dari UserProfilSeeder.
    public function run(): void
    {
        $skema = PkmData::kodeSkema();
        $idDosen = User::where('role', 'dosen')->orderBy('id')->pluck('id')->values();

        $semua = User::with('profilMahasiswa')
            ->where('role', 'mahasiswa')
            ->orderBy('id')
            ->get();

        $bukanTim = $semua
            ->reject(fn ($u) => in_array($u->profilMahasiswa?->nim, self::NIM_TIM, true))
            ->values();

        if ($bukanTim->count() >= self::TARGET_KELOMPOK) {
            $pakai = $bukanTim;
        } elseif ($semua->count() >= self::TARGET_KELOMPOK) {
            $pakai = $semua;
        } else {
            $pakai = $bukanTim;
        }

        $jumlah = min(self::TARGET_KELOMPOK, $pakai->count());

        if ($jumlah < self::TARGET_KELOMPOK && $this->command) {
            $this->command->warn(
                "KelompokSeeder: hanya {$jumlah} kelompok terbentuk dari target " . self::TARGET_KELOMPOK .
                '. Tambahkan data mahasiswa di UserProfilSeeder (butuh minimal ' . self::TARGET_KELOMPOK . ' mahasiswa).'
            );
        }

        if ($jumlah === 0) {
            return;
        }

        $daftarKetua = $pakai->take($jumlah)->values();
        $sisa = $pakai->slice($jumlah)->values();

        // Sisa mahasiswa dibagi rata sebagai anggota
        $anggotaTambahan = array_fill(0, $jumlah, []);
        foreach ($sisa as $i => $user) {
            $g = $i % $jumlah;
            if (count($anggotaTambahan[$g]) < self::MAKS_ANGGOTA - 1) {
                $anggotaTambahan[$g][] = $user;
            }
        }

        foreach ($daftarKetua as $idx => $ketua) {
            $nomor = $idx + 1;
            $tambahan = $anggotaTambahan[$idx];
            $penuh = (1 + count($tambahan)) >= self::MAKS_ANGGOTA;
            $minat = $ketua->profilMahasiswa?->minat_bidang;

            $kelompok = Kelompok::firstOrCreate(
                ['nama_kelompok' => "Kelompok PKM {$nomor}"],
                [
                    'skema_pkm' => $skema[$idx % count($skema)],
                    'deskripsi_kebutuhan' => $this->kebutuhan($idx, $minat),
                    'ketua_id' => $ketua->id,
                    'dosen_pembimbing_id' => ($idDosen->isNotEmpty() && $nomor % 3 !== 0)
                        ? $idDosen[$idx % $idDosen->count()]
                        : null,
                    'status_rekrutmen' => $penuh ? 'penuh' : 'terbuka',
                ]
            );

            AnggotaKelompok::firstOrCreate(
                ['kelompok_id' => $kelompok->id, 'user_id' => $ketua->id],
                ['peran_anggota' => 'ketua', 'status_bergabung' => 'diterima']
            );

            foreach ($tambahan as $user) {
                AnggotaKelompok::firstOrCreate(
                    ['kelompok_id' => $kelompok->id, 'user_id' => $user->id],
                    ['peran_anggota' => 'anggota', 'status_bergabung' => 'diterima']
                );
            }

            $this->isiChecklist($kelompok, $nomor);

            if (! $penuh) {
                Postingan::firstOrCreate(
                    ['kelompok_id' => $kelompok->id, 'tipe' => 'cari_anggota'],
                    [
                        'user_id' => $ketua->id,
                        'skema_pkm' => $kelompok->skema_pkm,
                        'isi' => "{$kelompok->nama_kelompok} ({$kelompok->skema_pkm}) sedang mencari anggota. " . $kelompok->deskripsi_kebutuhan,
                        'status' => 'aktif',
                    ]
                );
            }
        }
    }

    private function kebutuhan(int $idx, ?string $minat): string
    {
        $saran = self::SARAN_KEAHLIAN[$idx % count(self::SARAN_KEAHLIAN)];

        return $minat
            ? "Ketua berlatar {$minat}. Mencari anggota yang melengkapi, misalnya {$saran}."
            : "Mencari anggota yang melengkapi tim, misalnya {$saran}.";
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
