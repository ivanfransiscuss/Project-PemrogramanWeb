@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h1>Daftar Booking Bimbingan</h1>
            <p class="page-subtitle">
                @if(auth()->user()->role === 'dosen')
                    Persetujuan pengajuan bimbingan dari mahasiswa.
                @else
                    Riwayat pengajuan bimbingan kelompok Anda.
                @endif
            </p>
        </div>
        @if(auth()->user()->role === 'mahasiswa')
            <a href="{{ route('jadwal.index') }}" class="btn btn-primary">+ Buat Booking Baru</a>
        @endif
    </div>

    <div class="card">
        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal & Waktu</th>
                        <th>Kelompok</th>
                        <th>Topik Bimbingan</th>
                        <th>Status</th>
                        @if(auth()->user()->role === 'dosen')
                            <th>Aksi (Persetujuan)</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $b)
                        <tr>
                            <td>
                                <b>{{ \Carbon\Carbon::parse($b->jadwal->tanggal)->format('d M Y') }}</b><br>
                                <span style="font-size: 13px;">
                                    {{ \Carbon\Carbon::parse($b->jadwal->jam_mulai)->format('h:i A') }} - 
                                    {{ \Carbon\Carbon::parse($b->jadwal->jam_selesai)->format('h:i A') }}
                                </span>
                            </td>
                            <td>
                                <b>{{ $b->kelompok->nama_kelompok }}</b><br>
                                <span style="font-size: 13px;">Ketua: {{ $b->kelompok->ketua->name }}</span>
                            </td>
                            <td>{{ $b->topik_bimbingan }}</td>
                            <td>
                                @if($b->status_booking === 'menunggu')
                                    <span class="badge badge-oranye">Menunggu</span>
                                @elseif($b->status_booking === 'disetujui')
                                    <span class="badge badge-hijau">Disetujui</span>
                                @elseif($b->status_booking === 'ditolak')
                                    <span class="badge badge-merah">Ditolak</span>
                                @else
                                    <span class="badge">{{ ucfirst($b->status_booking) }}</span>
                                @endif
                            </td>
                            @if(auth()->user()->role === 'dosen')
                                <td>
                                    @if($b->status_booking === 'menunggu')
                                        <form action="{{ route('booking.updateStatus', $b->id_bimbingan) }}" method="POST" style="display: flex; gap: 8px;">
                                            @csrf @method('PUT')
                                            <button type="submit" name="status_booking" value="disetujui" class="btn btn-primary btn-sm">Setujui</button>
                                            <button type="submit" name="status_booking" value="ditolak" class="btn btn-danger btn-sm" data-konfirmasi="Yakin tolak bookingan ini?">Tolak</button>
                                        </form>
                                    @else
                                        <span style="font-size: 13px; color: var(--teks-sekunder);">Selesai diproses</span>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'dosen' ? '5' : '4' }}" style="text-align: center; padding: 24px;">
                                Belum ada data pengajuan booking.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection