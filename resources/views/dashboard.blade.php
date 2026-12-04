@extends('layouts.app')

@section('title', 'Dashboard - PKM Center FIK UPNVJ')

@section('content')
    <div class="page-header">
        <div>
            <h1>Dashboard PKM Center</h1>
            <p class="page-subtitle">
                Selamat datang, <strong>{{ $user->name }}</strong>. Pantau ringkasan progres, jadwal tahapan PKM, dan informasi terbaru di sini.
            </p>
        </div>
        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            @if (Route::has('repositori.index'))
                <a href="{{ route('repositori.index') }}" class="btn btn-secondary">Repositori PKM</a>
            @endif
            @if (Route::has('logbook.index'))
                <a href="{{ route('logbook.index') }}" class="btn btn-primary">Logbook Bimbingan</a>
            @endif
        </div>
    </div>

    <div class="grid-4" style="margin-bottom: 20px;">
        <div class="card" style="margin-bottom: 0;">
            <span class="form-hint">Total Kelompok PKM</span>
            <h2 style="font-size: 28px; margin-top: 4px;">{{ $statistik['total_kelompok'] }}</h2>
            <span class="form-hint">{{ $statistik['total_mahasiswa'] }} mahasiswa terdaftar</span>
        </div>

        <div class="card" style="margin-bottom: 0;">
            <span class="form-hint">Dosen Pembimbing</span>
            <h2 style="font-size: 28px; margin-top: 4px;">{{ $statistik['total_dosen'] }}</h2>
            <span class="form-hint">Rata-rata kuota: {{ $statistik['rata_kuota_dosen'] }} kelompok</span>
        </div>

        <div class="card" style="margin-bottom: 0;">
            <span class="form-hint">Dokumen Repositori</span>
            <h2 style="font-size: 28px; margin-top: 4px;">{{ $statistik['total_repositori'] }}</h2>
            <span class="form-hint">
                Tahun: {{ $statistik['tahun_repo_awal'] ?? '-' }} s.d. {{ $statistik['tahun_repo_terbaru'] ?? '-' }}
            </span>
        </div>

        <div class="card" style="margin-bottom: 0;">
            <span class="form-hint">Catatan Logbook</span>
            <h2 style="font-size: 28px; margin-top: 4px;">{{ $statistik['total_logbook'] }}</h2>
            <span class="form-hint">{{ $statistik['logbook_disetujui'] }} pertemuan disetujui</span>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Ringkasan Agregat Sistem &amp; Status Anda</h2>
            <span class="badge badge-hijau">{{ $user->role === 'dosen' ? 'Dosen Pembimbing' : 'Mahasiswa' }}</span>
        </div>

        <div class="grid-2">
            <div>
                <p style="font-weight: 600; margin-bottom: 8px;">Statistik Kuota Bimbingan Dosen (Agregat Eloquent)</p>
                <ul style="list-style: none; display: flex; flex-direction: column; gap: 6px; color: var(--teks-sekunder);">
                    <li>Jumlah Dosen Terdaftar (<code>count</code>): <strong style="color: var(--teks-utama);">{{ $statistik['total_dosen'] }}</strong></li>
                    <li>Rata-rata Kuota Bimbingan (<code>avg</code>): <strong style="color: var(--teks-utama);">{{ $statistik['rata_kuota_dosen'] }}</strong> kelompok</li>
                    <li>Kuota Terkecil (<code>min</code>): <strong style="color: var(--teks-utama);">{{ $statistik['min_kuota_dosen'] }}</strong> kelompok</li>
                    <li>Kuota Terbesar (<code>max</code>): <strong style="color: var(--teks-utama);">{{ $statistik['max_kuota_dosen'] }}</strong> kelompok</li>
                </ul>
            </div>

            <div>
                @if ($user->role === 'dosen')
                    <p style="font-weight: 600; margin-bottom: 8px;">Aktivitas Pembimbingan Anda</p>
                    <ul style="list-style: none; display: flex; flex-direction: column; gap: 6px; color: var(--teks-sekunder);">
                        <li>Kelompok Dibimbing: <strong style="color: var(--teks-utama);">{{ $ringkasanPeran['kelompok_bimbingan'] }}</strong></li>
                        <li>Pengajuan Dospem Menunggu: <strong style="color: var(--teks-utama);">{{ $ringkasanPeran['pengajuan_menunggu'] }}</strong></li>
                        <li>Logbook Menunggu Review: <strong style="color: var(--teks-utama);">{{ $ringkasanPeran['logbook_menunggu'] }}</strong></li>
                    </ul>
                @else
                    <p style="font-weight: 600; margin-bottom: 8px;">Progres Kelompok Anda</p>
                    @if ($ringkasanPeran['kelompok'])
                        <ul style="list-style: none; display: flex; flex-direction: column; gap: 6px; color: var(--teks-sekunder);">
                            <li>Nama Kelompok: <strong style="color: var(--teks-utama);">{{ $ringkasanPeran['kelompok']->nama_kelompok }}</strong> ({{ $ringkasanPeran['kelompok']->skema_pkm }})</li>
                            <li>Checklist Proposal Selesai: <strong style="color: var(--teks-utama);">{{ $ringkasanPeran['selesai_todo'] }} / {{ $ringkasanPeran['total_todo'] }}</strong> tugas</li>
                            <li>Riwayat Logbook Bimbingan: <strong style="color: var(--teks-utama);">{{ $ringkasanPeran['jumlah_logbook'] }}</strong> pertemuan</li>
                            <li>Booking Bimbingan Aktif: <strong style="color: var(--teks-utama);">{{ $ringkasanPeran['booking_aktif'] }}</strong> jadwal</li>
                        </ul>
                    @else
                        <p style="color: var(--teks-sekunder); margin-bottom: 10px;">
                            Anda belum tergabung dalam kelompok PKM mana pun.
                        </p>
                        @if (Route::has('kelompok.create'))
                            <a href="{{ route('kelompok.create') }}" class="btn btn-primary btn-sm">Buat Kelompok Baru</a>
                        @endif
                    @endif
                @endif
            </div>
        </div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Timeline PKM 2026/2027</h2>
            </div>

            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Tahapan</th>
                            <th>Periode</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($timelinePkm as $item)
                            <tr>
                                <td>
                                    <strong style="color: var(--teks-utama);">{{ $item['tahap'] }}</strong>
                                    <div class="form-hint">{{ $item['keterangan'] }}</div>
                                </td>
                                <td style="white-space: nowrap;">{{ $item['periode'] }}</td>
                                <td>
                                    @if ($item['status'] === 'Berjalan')
                                        <span class="badge badge-hijau">{{ $item['status'] }}</span>
                                    @elseif ($item['status'] === 'Segera')
                                        <span class="badge badge-oranye">{{ $item['status'] }}</span>
                                    @else
                                        <span class="badge">{{ $item['status'] }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Berita &amp; Pengumuman PKM</h2>
            </div>

            <div style="display: flex; flex-direction: column; gap: 14px;">
                @foreach ($beritaPkm as $berita)
                    <div style="padding-bottom: 12px; border-bottom: 1px solid var(--warna-border);">
                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 4px;">
                            <span class="badge badge-hijau">{{ $berita['kategori'] }}</span>
                            <span class="form-hint" style="margin-top: 0;">{{ $berita['tanggal'] }}</span>
                        </div>
                        <h3 style="font-size: 15px; margin-bottom: 4px;">{{ $berita['judul'] }}</h3>
                        <p style="font-size: 14px; color: var(--teks-sekunder);">{{ $berita['ringkasan'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection