@extends('layouts.app')

@section('title', 'Detail Dosen Pembimbing - PKM Center FIK UPNVJ')

@section('content')
<div class="content-container">
    <div class="page-header">
        <div>
            <h1>{{ $dosen->user->name ?? 'Dosen #' . $dosen->user_id }}</h1>
            <p class="page-subtitle">NIDN {{ $dosen->nidn }} &middot; Informasi keahlian, kuota, dan riwayat bimbingan.</p>
        </div>
        <div style="display: flex; gap: 10 px; flex-wrap: wrap;">
            <a href="{{ route('dosen.index') }}" class="btn btn-secondary">Kembali</a>
            @if ($sisaKuota > 0)
                <a href="{{ route('pengajuan.create', ['dosen_id' => $dosen->user_id]) }}" class="btn btn-primary">
                    Ajukan ke Dosen ini 
                </a>
            @endif
        </div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Profil &amp; Keahlian</h2>
                @if ($sisaKuota > 0)
                    <span class="badge badge-hijau">Tersedia</span>
                @else
                    <span class="badge badge-merah">Penuh</span>
                @endif
            </div>
            <div class="card=body">
                <p style="margin-bottom: 10 px;"><strong>Nama Lengkap:</strong> {{ $dosen->user->name ?? '-' }}</p>
                <p style="margin-bottom: 10 px;"><strong>NIDN:</strong> {{ $dosen->bidang_keahlian }}</p>
                <p style="margin-bottom: 10 px;"><strong>Bidang Keahlian:</strong> {{ $dosen->bidang_keahlian }}</p>
                <p>
                    <strong>Kuota Bimbingan:</strong>
                    {{ $terpakai }} terpakai / {{ $dosen->kuota_bimbingan }} total
                    (<strong>Sisa {{ $sisaKuota }}</strong>)
                </p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Kelompok Bimbingan Aktif</h2>
                <span class="badge">{{ $kelompokBimbingan->count() }} Kelompok</span>
            </div>
            <div class="card-body">
                @if ($kelompokBimbingan->isNotEmpty())
                    <ul style="padding-left: 18px; display: flex; flex-direction: column; gap: 8px;">
                        @foreach ($kelompokBimbingan as $kelompok)
                            <li>
                                <strong style="color: var(--teks-utama);">{{ $kelompok->nama_kelompok }}</strong>
                                <span class="badge badge-hijau" style="margin-left: 6px;">{{ $kelompok->skema_pkm}}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p style="color: var(--teks-sekunder);">Belum ada kelompok bimbingan yang ditetapkan.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Riwayat Pengajuan Masuk</h2>
        </div>
        <div class="table-wrapper" style="border: none;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kelompok</th>
                        <th>Judul Proposal</th>
                        <th>Status</th>
                        <th>Catatan Dosen</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengajuanMasuk as $item)
                        <tr>
                            <td style="color: var(--teks-utama); font-weight: 500;">
                                {{ $item->kelompok->nama_kelompok ?? '-' }}
                            </td>
                            <td style="color: var(--teks-utama);">{{ $item->judul_proposal }}</td>
                            <td>
                                @if ($item->status === 'disetujui')
                                    <span class="badge badge-hijau">Disetujui</span>
                                @elseif ($item->status === 'ditolak')
                                    <span class="badge badge-merah">Ditolak</span>
                                @else
                                    <span class="badge badge-oranye">Menunggu</span>
                                @endif
                            </td>
                            <td>{{ $item->catatan_dosen ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">Belum ada pengajuan masuk untuk dosen ini.</td>
                        </tr>
                    @endforelse 
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection