<?php

namespace App\Http\Controllers;

use App\Models\Kelompok;
use App\Models\PengajuanDospem;
use App\Models\ProfilDosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index(Request $request)
    {
        $query = ProfilDosen::with('user');

        if ($request->filled('keahlian')) {
            $keyword = $request->string('keahlian')->trim();
            $query->where(function ($q) use ($keyword) {
                $q->where('bidang_keahlian', 'like', '%' . $keyword . '%')
                  ->orWhere('nidn', 'like', '%' . $keyword . '%')
                  ->orWhereHas('user', function ($u) use ($keyword) {
                      $u->where('name', 'like', '%' . $keyword . '%');
                  });
            });
        } 

        $dosens = $query->orderBy('id')->paginate(6)->withQueryString();

        // menghitung jumlah kelompok yang sudah menjadikan dosen sebagai pembimbing berdasarkan user_id
        $userIds = $dosens->getCollection()->pluck('user_id')->filter()->unique();
        $terpakaiPerDosen = Kelompok::whereIn('dosen_pembimbing_id', $userIds)
            ->selectRaw('dosen_pembimbing_id, count(*) as total')
            ->groupBy('dosen_pembimbing_id')
            ->pluck('total', 'dosen_pembimbing_id');

        return view('dosen.index', [
            'dosens'            => $dosens,
            'terpakaiPerDosen'  => $terpakaiPerDosen,
        ]);
    }

    public function show(ProfilDosen $dosen)
    {
        $dosen->load('user');

        $kelompokBimbingan = Kelompok::with('ketua')
            ->where('dosen_pembimbing_id', $dosen->user_id)
            ->latest()
            ->get();

        $pengajuanMasuk = PengajuanDospem::with('kelompok')
            ->where('dosen_id', $dosen->user_id)
            ->latest()
            ->get();

        $terpakai = $kelompokBimbingan->count();
        $sisaKuota = max(0, $dosen->kuota_bimbingan - $terpakai);

        return view('dosen.show', [
            'dosen'             => $dosen,
            'kelompokBimbingan' => $kelompokBimbingan,
            'pengajuanMasuk'    => $pengajuanMasuk,
            'terpakai'          => $terpakai,
            'sisaKuota'         => $sisaKuota,
        ]);
    }
}