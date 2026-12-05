@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h1>Daftar Jadwal Bimbingan</h1>
            <p class="page-subtitle">Kelola slot waktu bimbingan Anda.</p>
        </div>
        @if(auth()->user()->role === 'dosen')
            <a href="{{ route('jadwal.create') }}" class="btn btn-primary">+ Tambah Jadwal</a>
        @endif
    </div>

    <div class="card">
        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>Dosen</th> 
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Metode</th>
                        <th>Lokasi/Link</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwals as $jadwal)
                        <tr>
                            <td>{{ $jadwal->dosen->name ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d M Y') }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('h:i A') }} - 
                                {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('h:i A') }}
                            </td>
                            <td>{{ ucfirst($jadwal->metode) }}</td>
                            <td>{{ $jadwal->lokasi_atau_link }}</td>
                            <td>
                                <span class="badge {{ $jadwal->status_slot === 'tersedia' ? 'badge-hijau' : 'badge-merah' }}">
                                    {{ ucfirst($jadwal->status_slot) }}
                                </span>
                            </td>
                            <td>
                                @if(auth()->user()->role === 'mahasiswa' && $jadwal->status_slot === 'tersedia')
                                    <a href="{{ route('booking.create', $jadwal->id_jadwal) }}" class="btn btn-primary btn-sm">Booking</a>
                                @elseif(auth()->user()->role === 'dosen')
                                    <a href="{{ route('jadwal.edit', $jadwal->id_jadwal) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form action="{{ route('jadwal.destroy', $jadwal->id_jadwal) }}" method="POST" style="display:inline;">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" data-konfirmasi="Yakin hapus jadwal ini?">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align:center;">Belum ada jadwal.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection