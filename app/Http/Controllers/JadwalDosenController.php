<?php

namespace App\Http\Controllers;

use App\Models\JadwalDosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JadwalDosenController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'dosen') {
            // Dosen melihat jadwal miliknya sendiri
            $jadwals = JadwalDosen::with('dosen')
                ->where('dosen_id', $user->id)
                ->orderBy('tanggal', 'asc')
                ->orderBy('jam_mulai', 'asc')
                ->get();
        } else {
            $keanggotaan = $user->keanggotaan()
                ->where('status_bergabung', 'diterima')
                ->first();

            $kelompok = $keanggotaan ? $keanggotaan->kelompok : null;

            if (!$kelompok || !$kelompok->dosen_pembimbing_id) {
                $jadwals = collect([]); 
                return view('jadwal.index', compact('jadwals'))->with('error', 'Kamu belum memiliki kelompok atau dosen pembimbing yang disetujui. Tidak ada jadwal yang bisa dilihat.');
            }

            $jadwals = JadwalDosen::with('dosen')
                ->where('dosen_id', $kelompok->dosen_pembimbing_id)
                ->orderBy('tanggal', 'asc')
                ->orderBy('jam_mulai', 'asc')
                ->get();
        }

        return view('jadwal.index', compact('jadwals'));
    }

    public function create()
    {
        abort_if(Auth::user()->role !== 'dosen', 403, 'Akses ditolak. Hanya dosen yang bisa membuat jadwal.');
        return view('jadwal.create');
    }

    public function store(Request $request)
    {
        abort_if(Auth::user()->role !== 'dosen', 403, 'Akses ditolak.');

        $validated = $request->validate([
            'tanggal' => 'required|date|after_or_equal:today',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'metode' => 'required|in:online,offline',
            'lokasi_atau_link' => 'required|string',
        ]);

        $validated['dosen_id'] = Auth::id();
        $validated['status_slot'] = 'tersedia';

        JadwalDosen::create($validated);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan!');
    }

    public function edit($id_jadwal)
    {
        abort_if(Auth::user()->role !== 'dosen', 403, 'Akses ditolak.');
        
        $jadwal = JadwalDosen::findOrFail($id_jadwal);
        abort_if($jadwal->dosen_id !== Auth::id(), 403, 'Akses ditolak. Ini bukan jadwal Anda.');

        return view('jadwal.edit', compact('jadwal'));
    }

    public function update(Request $request, $id_jadwal)
    {
        abort_if(Auth::user()->role !== 'dosen', 403, 'Akses ditolak.');
        
        $jadwal = JadwalDosen::findOrFail($id_jadwal);
        abort_if($jadwal->dosen_id !== Auth::id(), 403, 'Akses ditolak.');

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'metode' => 'required|in:online,offline',
            'lokasi_atau_link' => 'required|string',
            'status_slot' => 'required|in:tersedia,penuh,selesai'
        ]);

        $jadwal->update($validated);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil diperbarui!');
    }

    public function destroy($id_jadwal)
    {
        abort_if(Auth::user()->role !== 'dosen', 403, 'Akses ditolak.');
        
        $jadwal = JadwalDosen::findOrFail($id_jadwal);
        abort_if($jadwal->dosen_id !== Auth::id(), 403, 'Akses ditolak.');

        $jadwal->delete();

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil dihapus!');
    }
}