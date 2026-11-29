@extends('layouts.app')

@section('title', 'Direktori Dosen Pembimbing - PKM Center FIK UPNVJ')

@section('content')
<div class="content-container">
    <div class="page-header">
        <div>
            <h1>Direktori Dosen Pembimbing</h1>
            <p class="page-subtitle">Telusuri bidang keahlian dan ketersediaan kuota bimbingan dosen PKM.</p>
        </div>
        <div>
            <a href="{{ route('pengajuan.create') }}" class="btn btn-primary">Ajukan Judul &amp; Dospem</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-sukses">
            <span>{{ session('success') }}</span>
            <button type="button" class="alert-close" aria-label="Tutup">&times;</button>
        </div>
    @endif

    <div class="card>
        <form method="get" action="{{ route('dosen.index') }}" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
            <input 
                type="text"
                nama="keahlian"
                value="{{ request('keahlian') }}"
                class="form-control"
                style="max-width: 360 px;"
                placeholder="Cari bidang keahlian, nama dosen, atau NIDN"
            >
            <button type="submit" class="btn btn-secondary">Cari</button>
            @if (request('keahlian'))
                <a href="{{ route('dosen.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
    </div>

    <div class="grid-3">
        @forelse ($dosens as $dosen)
            @php 
                $terpakai = $terpakaiPerDosen[$dosen->user_id] ?? 0;
                $sisa = max(0, $dosen->kuota_bimbingan - $terpakai);
            @endphp
            <div class="card" style="margin_bottom: 0; display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <div class="card-header">
                        <div>
                            <div class="card-title">{{ $dosen->user->name ?? 'Dosen #' . $dosen->user_id }}</div>
                            <span class="form-hint" style="margin-top: 2px;">NIDN: {{ $dosen->nidn }}</span>
                        </div>
                        @if ($sisa > 0)
                            <span class="badge badge-hijau">Sisa Kuota: {{ $sisa }}>/span>
                        @else
                            <span class="badge badge-merah">Kuota Penuh</span>
                        @endif
                    </div>
                    <div class="card-body">
                        <p style="margin-bottom: 10px;">
                            <strong style="color: car(--teks-utama);">Bidang Keahlian:</strong><br>
                            <span style="color: var(--teks-sekunder);">{{ $dosen->bidang_keahlian }}</span>
                        </p>
                        <p class="form-hint" style="font-size: 13 px;">
                            Kuota terpakai: <strong>{{ $terpakai }}</strong> dari <strong>{{ $dosen->kuota_bimbingan }}</strong>
                        </p>
                    </div>
                </div>

                <div style="display: flex; gap: 8px; margin-top: 16 px; padding-top: 14 px; border-top: 1px solid var(--warna-border);">
                    <a href="{{ route('dosen.show', $dosen->id) }}" class="btn btn-secondary btn-sm" style="flex: 1;">
                        Detail 
                    </a>
                    @if ($sisa > 0)
                        <a href="{{ route('pengajuan.create', ['dosen_id' => $dosen->user_id]) }}" class="btn btn-primary btn-sm" style="flex: 1";>
                            Ajukan Dospem
                        </a>
                    @else
                        <span class="btn btn-secondary btn-sm" style="flex: 1; opacity: 0.6; cursor: not-allowed;">
                            Penuh
                        </span>
                    @endif
                </div>
            </div>
        @empty
            <div class="card" style="grid-column: 1 / -1;">
                <p style="color: var(--teks-sekunder);">Belum ada data profil dosen yang sesuai.</p>
            </div>
        @endforelse
    </div>

    <div>
        {{ $dosens->links() }}
    </div>
</div>
@endsection