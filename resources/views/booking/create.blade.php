@extends('layouts.app')

@section('content')
<div class="content-container">
    <div class="page-header">
        <div>
            <h1>Form Pengajuan Booking</h1>
            <p class="page-subtitle">Ajukan jadwal bimbingan untuk kelompok Anda.</p>
        </div>
        <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">&larr; Kembali ke Jadwal</a>
    </div>

    @if(session('error'))
        <div class="alert alert-error">
            <span>{{ session('error') }}</span>
            <button class="alert-close">&times;</button>
        </div>
    @endif

    <div class="card" style="max-width: 800px;">
        <div class="card-header">
            <h3 class="card-title">Detail Jadwal yang Dipilih</h3>
        </div>
        <div class="card-body">
            <div class="grid-2" style="margin-bottom: 20px; background-color: var(--bg-halaman); padding: 16px; border-radius: 6px; border: 1px solid var(--warna-border);">
                <div>
                    <p style="margin-bottom: 4px; font-size: 13px; color: var(--teks-sekunder);">Tanggal</p>
                    <p style="font-weight: 600; color: var(--teks-utama);">{{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d F Y') }}</p>
                </div>
                <div>
                    <p style="margin-bottom: 4px; font-size: 13px; color: var(--teks-sekunder);">Waktu (Jam)</p>
                    <p style="font-weight: 600; color: var(--teks-utama);">
                        {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('h:i A') }} - 
                        {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('h:i A') }}
                    </p>
                </div>
                <div>
                    <p style="margin-bottom: 4px; font-size: 13px; color: var(--teks-sekunder);">Metode</p>
                    <p style="font-weight: 600; color: var(--teks-utama);">{{ ucfirst($jadwal->metode) }}</p>
                </div>
                <div>
                    <p style="margin-bottom: 4px; font-size: 13px; color: var(--teks-sekunder);">Lokasi/Link</p>
                    <p style="font-weight: 600; color: var(--teks-utama);">{{ $jadwal->lokasi_atau_link }}</p>
                </div>
            </div>

            <form action="{{ route('booking.store') }}" method="POST">
                @csrf
                <input type="hidden" name="jadwal_id" value="{{ $jadwal->id_jadwal }}">
                
                <div class="form-group">
                    <label class="form-label">Topik Bimbingan yang Ingin Dibahas</label>
                    <textarea name="topik_bimbingan" class="form-control" rows="4" required placeholder="Contoh: Revisi BAB 1 dan BAB 2, persiapan presentasi..."></textarea>
                    <span class="form-hint">Jelaskan secara singkat topik yang ingin didiskusikan dengan dosen.</span>
                    @error('topik_bimbingan') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div style="margin-top: 24px;">
                    <button type="submit" class="btn btn-primary">Kirim Pengajuan Booking</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection