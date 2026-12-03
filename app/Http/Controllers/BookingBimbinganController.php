<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MemilikiKelompok;
use App\Models\BookingBimbingan;
use App\Models\JadwalDosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingBimbinganController extends Controller
{
    // Gunakan trait buatan temanmu
    use MemilikiKelompok;

    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'dosen') {
            // Dosen melihat semua bookingan yang masuk ke jadwalnya
            $bookings = BookingBimbingan::whereHas('jadwal', function ($query) use ($user) {
                $query->where('dosen_id', $user->id);
            })->orderBy('created_at', 'desc')->get();
        } else {
            $kelompok = $this->kelompokSaya();
            if (!$kelompok) {
                return redirect()->route('match.index')->with('error', 'Kamu belum tergabung dalam kelompok manapun.');
            }
            $bookings = BookingBimbingan::where('kelompok_id', $kelompok->id)
                ->orderBy('created_at', 'desc')
                ->get();
        }

        // CUKUP SATU BARIS INI
        return view('booking.index', compact('bookings'));
    }

    public function create($jadwal_id)
    {
        $jadwal = JadwalDosen::findOrFail($jadwal_id);
        return view('booking.create', compact('jadwal'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jadwal_id' => 'required|exists:jadwal_dosen,id_jadwal',
            'topik_bimbingan' => 'required|string',
        ]);

        $kelompok = $this->kelompokSaya();

        if (!$kelompok) {
            return back()->with('error', 'Kamu harus punya kelompok untuk melakukan booking.');
        }

        // Cek apakah sudah pernah booking di jadwal yang sama
        $cek = BookingBimbingan::where('jadwal_id', $request->jadwal_id)
            ->where('kelompok_id', $kelompok->id)
            ->first();

        if ($cek) {
            return back()->with('error', 'Kelompok kamu sudah booking di jadwal ini.');
        }

        BookingBimbingan::create([
            'jadwal_id' => $request->jadwal_id,
            'kelompok_id' => $kelompok->id,
            'topik_bimbingan' => $request->topik_bimbingan,
            'status_booking' => 'menunggu',
        ]);

        return redirect()->route('booking.index')->with('success', 'Booking berhasil diajukan!');
    }

    public function updateStatus(Request $request, $id_bimbingan)
    {
        $request->validate([
            'status_booking' => 'required|in:disetujui,ditolak',
        ]);

        $booking = BookingBimbingan::findOrFail($id_bimbingan);
        
        if ($booking->jadwal->dosen_id !== Auth::id()) {
            return back()->with('error', 'Akses ditolak.');
        }

        $booking->update([
            'status_booking' => $request->status_booking,
        ]);

        if ($request->status_booking === 'disetujui') {
            $booking->jadwal->update(['status_slot' => 'penuh']);
        }

        return back()->with('success', 'Status booking berhasil diubah menjadi ' . $request->status_booking);
    }
}