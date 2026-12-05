<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MemilikiKelompok;
use App\Models\BookingBimbingan;
use App\Models\Kelompok;
use App\Models\Logbook;
use App\Models\PengajuanDospem;
use App\Models\ProfilDosen;
use App\Models\RepositoriPkm;
use App\Models\Todo;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    use MemilikiKelompok;

    public function index()
    {
        $user = Auth::user();

        // Data agregat sistem untuk ringkasan dashboard
        $statistik = [
            'total_kelompok' => Kelompok::count(),
            'total_mahasiswa' => User::where('role', 'mahasiswa')->count(),
            'total_dosen' => ProfilDosen::count(),
            'total_repositori' => RepositoriPkm::count(),
            'total_logbook' => Logbook::count(),
            'logbook_disetujui' => Logbook::where('status', 'disetujui')->count(),
            'rata_kuota_dosen' => round((float) (ProfilDosen::avg('kuota_bimbingan') ?? 0), 1),
            'min_kuota_dosen' => (int) (ProfilDosen::min('kuota_bimbingan') ?? 0),
            'max_kuota_dosen' => (int) (ProfilDosen::max('kuota_bimbingan') ?? 0),
            'tahun_repo_awal' => RepositoriPkm::min('tahun'),
            'tahun_repo_terbaru' => RepositoriPkm::max('tahun'),
        ];

        // Distribusi kapasitas kuota bimbingan dosen (untuk Bar chart)
        $distribusiKuota = ProfilDosen::select('kuota_bimbingan', DB::raw('count(*) as jumlah_dosen'))
            ->whereNotNull('kuota_bimbingan')
            ->groupBy('kuota_bimbingan')
            ->orderBy('kuota_bimbingan', 'asc')
            ->get();

        // Sebaran skema pkm dari kelompok terdaftar (untuk Donat chart)
        $sebaranSkema = Kelompok::select('skema_pkm', DB::raw('count(*) as total'))
            ->whereNotNull('skema_pkm')
            ->groupBy('skema_pkm')
            ->orderByDesc('total')
            ->get();

        $ringkasanPeran = [];
        if ($user->role === 'dosen') {$ringkasanPeran = [
                'kelompok_bimbingan' => Kelompok::where('dosen_pembimbing_id', $user->id)->count(),
                'pengajuan_menunggu' => PengajuanDospem::where('dosen_id', $user->id)
                    ->where('status', 'menunggu')
                    ->count(),
                'logbook_menunggu' => Logbook::where('status', 'menunggu_review')
                    ->where(function ($q) use ($user) {
                        $q->where('dosen_id',$user->id)
                            ->orWhereHas('kelompok', fn ($k) => $k->where('dosen_pembimbing_id',$user->id));
                    })
                    ->count(),
            ];
        } else {
            $kelompok = $this->kelompokSaya();$totalTodo = $kelompok ? Todo::where('kelompok_id', $kelompok->id)->count() : 0;
            $selesaiTodo =$kelompok
                ? Todo::where('kelompok_id', $kelompok->id)->where('is_selesai', true)->count()
                : 0;
            $jumlahLogbook = $kelompok ? Logbook::where('kelompok_id', $kelompok->id)->count() : 0;
            $bookingAktif =$kelompok
                ? BookingBimbingan::where('kelompok_id', $kelompok->id)
                    ->whereIn('status_booking', ['menunggu', 'disetujui'])
                    ->count()
                : 0;

            $ringkasanPeran = [
                'kelompok' => $kelompok,
                'total_todo' => $totalTodo,
                'selesai_todo' => $selesaiTodo,
                'persen_todo' => $totalTodo > 0 ? round(($selesaiTodo / $totalTodo) * 100, 1) : 0, 'jumlah_logbook' =>$jumlahLogbook,
                'booking_aktif' => $bookingAktif,
            ];
        }

        $timelinePkm = [
            [
                'tahap' => '1. Sosialisasi & Pembentukan Tim',
                'periode' => 'November - Desember 2026',
                'keterangan' => 'Pencarian anggota lintas angkatan/keahlian melalui PKM Match dan penyusunan tim 3-5 mahasiswa.',
                'status' => 'Berjalan',
            ],
            [
                'tahap' => '2. Pengajuan Judul & Dosen Pembimbing',
                'periode' => 'Desember 2026 - Januari 2027',
                'keterangan' => 'Pemilihan dosen pembimbing sesuai bidang keahlian dan pengajuan abstrak singkat.',
                'status' => 'Segera',
            ],
            [
                'tahap' => '3. Bimbingan & Penyusunan Proposal',
                'periode' => 'Januari - Februari 2027',
                'keterangan' => 'Pelaksanaan bimbingan rutin, pencatatan logbook revisi, dan pengecekan checklist kelengkapan PKM.',
                'status' => 'Mendatang',
            ],
            [
                'tahap' => '4. Seleksi Internal FIK & Unggah Simbelmawa',
                'periode' => 'Februari - Maret 2027',
                'keterangan' => 'Validasi akhir dokumen oleh dosen pembimbing dan operator kampus sebelum batas unggah nasional.',
                'status' => 'Mendatang',
            ],
        ];

        $beritaPkm = [
            [
                'judul' => 'Pembukaan Pendaftaran Tim PKM FIK UPNVJ 2026/2027',
                'tanggal' => '25 November 2026',
                'kategori' => 'Pengumuman',
                'ringkasan' => 'Mahasiswa aktif S1/D3 FIK dipersilakan membentuk tim beranggotakan 3-5 orang dan melengkapi biodata pada PKM Center.',
            ],
            [
                'judul' => 'Pembaruan Template & Checklist Administrasi Proposal PKM',
                'tanggal' => '28 November 2026',
                'kategori' => 'Pedoman',
                'ringkasan' => 'Gunakan template terbaru di menu Repositori PKM serta pastikan seluruh poin di menu To-Do List terpenuhi sebelum validasi.',
            ],
            [
                'judul' => 'Ketentuan Pencatatan Logbook Bimbingan Bersama Dospem',
                'tanggal' => '30 November 2026',
                'kategori' => 'Akademik',
                'ringkasan' => 'Setiap pertemuan bimbingan wajib dicatat di Logbook Bimbingan agar progres revisi dari dosen terdokumentasi rapi.',
            ],
        ];

        return view('dashboard', [
            'user' => $user,
            'statistik' => $statistik,
            'distribusiKuota' => $distribusiKuota,
            'sebaranSkema' => $sebaranSkema,
            'ringkasanPeran' => $ringkasanPeran,
            'timelinePkm' => $timelinePkm,
            'beritaPkm' => $beritaPkm,
        ]);
    }
}