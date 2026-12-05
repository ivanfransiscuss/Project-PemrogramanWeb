<?php

namespace App\Http\Controllers;

use App\Models\Kelompok;
use App\Models\PengajuanDospem;
use App\Models\ProfilDosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengajuanDospemController extends Controller
{

    private function queryKelompokMilikUser(int $userId)
    {
        return Kelompok::query()->where(function ($q) use ($userId) {
            $q->where('ketua_id', $userId);

            if (method_exists(Kelompok::class, 'anggota')) {
                $q->orWhereHas('anggota', function ($anggotaQuery) use ($userId) {
                    $anggotaQuery->where('user_id', $userId)
                        ->where('status_bergabung', 'diterima');
                });
            }
        });
    }

    public function create(Request $request)
    {
        $userId = (int) auth()->id();

        $kelompoks = $this->queryKelompokMilikUser($userId)
            ->orderByRaw("CAST(REGEXP_SUBSTR(nama_kelompok, '[0-9]+') AS UNSIGNED), nama_kelompok")
            ->get();

        $dosens = ProfilDosen::with('user')->orderBy('id')->get();

        $terpakaiPerDosen = Kelompok::whereNotNull('dosen_pembimbing_id')
            ->selectRaw('dosen_pembimbing_id, count(*) as total')
            ->groupBy('dosen_pembimbing_id')
            ->pluck('total', 'dosen_pembimbing_id');

        return view('pengajuan.create', [
            'kelompoks'        => $kelompoks,
            'dosens'           => $dosens,
            'terpakaiPerDosen' => $terpakaiPerDosen,
            'selectedDosenId'  => $request->query('dosen_id'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kelompok_id'      => ['required', 'integer', 'exists:kelompok,id'],
            'dosen_id'         => ['required', 'integer', 'exists:profil_dosen,user_id'],
            'judul_proposal'   => ['required', 'string', 'max:255'],
            'abstract_singkat' => ['required', 'string', 'max:2000'],
        ]);

        $bolehMengajukanKelompok = $this->queryKelompokMilikUser((int) auth()->id())
            ->where('id', $validated['kelompok_id'])
            ->exists();

        if (!$bolehMengajukanKelompok) {
            return back()
                ->withInput()
                ->withErrors([
                    'kelompok_id' => 'Anda tidak terdaftar sebagai ketua atau anggota aktif pada kelompok yang dipilih.',
                ]);
        }

        $sudahAda = PengajuanDospem::where('kelompok_id', $validated['kelompok_id'])
            ->where('dosen_id', $validated['dosen_id'])
            ->exists();

        if ($sudahAda) {
            return back()
                ->withInput()
                ->withErrors([
                    'dosen_id' => 'Kelompok ini sudah pernah mengajukan ke dosen tersebut.',
                ]);
        }

        PengajuanDospem::create([
            'kelompok_id'      => $validated['kelompok_id'],
            'dosen_id'         => $validated['dosen_id'],
            'judul_proposal'   => $validated['judul_proposal'],
            'abstract_singkat' => $validated['abstract_singkat'],
            'status'           => 'menunggu',
        ]);

        $redirectRoute = in_array(auth()->user()?->role, ['dosen'])
            ? 'pengajuan.persetujuan'
            : 'dosen.index';

        return redirect()
            ->route($redirectRoute)
            ->with('success', 'Pengajuan judul dan dosen pembimbing berhasil dikirim.');
    }

    public function persetujuan(Request $request)
    {
        $user = auth()->user();
        $query = PengajuanDospem::with(['kelompok', 'dosen.profilDosen']);

        if ($user?->role === 'dosen') {
            $query->where('dosen_id', $user->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $pengajuans = $query->latest()->paginate(10)->withQueryString();

        return view('pengajuan.persetujuan', [
            'pengajuans' => $pengajuans,
        ]);
    }

    public function updateStatus(Request $request, PengajuanDospem $pengajuan)
    {
        $user = auth()->user();

        if (!in_array($user?->role, ['dosen'])) {
            abort(403, 'Hanya dosen yang dapat menetapkan persetujuan.');
        }

        if ($user?->role === 'dosen' && (int) $pengajuan->dosen_id !== (int) $user->id) {
            abort(403, 'Anda tidak dapat memproses pengajuan untuk dosen lain.');
        }

        $validated = $request->validate([
            'status'        => ['required', 'in:disetujui,ditolak'],
            'catatan_dosen' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            DB::transaction(function () use ($validated, $pengajuan) {
                $lockedPengajuan = PengajuanDospem::whereKey($pengajuan->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedPengajuan->status !== 'menunggu') {
                    throw new \RuntimeException('Status pengajuan ini sudah ditetapkan dan tidak dapat diubah lagi.');
                }

                if ($validated['status'] === 'disetujui') {
                    $profilDosen = ProfilDosen::where('user_id', $lockedPengajuan->dosen_id)
                        ->lockForUpdate()
                        ->first();

                    $kelompok = Kelompok::lockForUpdate()->findOrFail($lockedPengajuan->kelompok_id);
                    $terpakai = Kelompok::where('dosen_pembimbing_id', $lockedPengajuan->dosen_id)
                        ->where('id', '!=', $kelompok->id)
                        ->count();

                    if ($profilDosen && $terpakai >= $profilDosen->kuota_bimbingan) {
                        throw new \RuntimeException('Kuota bimbingan dosen ini sudah penuh.');
                    }

                    $kelompok->update([
                        'dosen_pembimbing_id' => $lockedPengajuan->dosen_id,
                    ]);
                }

                $lockedPengajuan->update([
                    'status'        => $validated['status'],
                    'catatan_dosen' => $validated['catatan_dosen'] ?? null,
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['status' => $e->getMessage()]);
        }

        return back()->with('success', 'Keputusan pengajuan dosen pembimbing berhasil disimpan.');
    }
}