@extends('layouts.app')

@section('title', 'Persetujuan Pengajuan Dospem - PKM Center FIK UPNVJ')

@section('content')
<div class="content-container">
    <div class="page-header">
        <div>
            <h1>Persetujuan Pengajuan Judul &amp; Dosen Pembimbing</h1>
            <p class="page-subtitle">Tinjau pengajuan kelompok lalu tetapkan keputusan persetujuan atau penolakan.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-sukses">
            <span>{{ session('success') }}</span>
            <button type="button" class="alert-close" aria-label="Tutup">&times;</button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            <div>
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
            <button type="button" class="alert-close" aria-label="Tutup">&times;</button>
        </div>
    @endif

    <div class="card">
        <form method="GET" action="{{ route('pengajuan.persetujuan') }}" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
            <select name="status" class="form-control" style="max-width: 220px;">
                <option value="">Semua Status</option>
                <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
            <button type="submit" class="btn btn-secondary">Filter</button>
            @if (request('status'))
                <a href="{{ route('pengajuan.persetujuan') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
    </div>

    <div class="card">
        <div class="table-wrapper" style="border: none;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kelompok</th>
                        <th>Dosen Tujuan</th>
                        <th>Judul &amp; Abstrak Singkat</th>
                        <th>Status</th>
                        <th>Keputusan &amp; Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengajuans as $pengajuan)
                        <tr>
                            <td style="color: var(--teks-utama); font-weight: 600;">
                                {{ $pengajuan->kelompok->nama_kelompok ?? '-' }}<br>
                                <span class="form-hint">{{ $pengajuan->kelompok->skema_pkm ?? '' }}</span>
                            </td>
                            <td style="color: var(--teks-utama);">
                                {{ $pengajuan->dosen->name ?? 'Dosen #' . $pengajuan->dosen_id }}
                            </td>
                            <td style="max-width: 360px;">
                                <div style="color: var(--teks-utama); font-weight: 600; margin-bottom: 4px;">
                                    {{ $pengajuan->judul_proposal }}
                                </div>
                                <div style="font-size: 13px; color: var(--teks-sekunder);">
                                    {{ $pengajuan->abstract_singkat }}
                                </div>
                            </td>
                            <td>
                                @if ($pengajuan->status === 'disetujui')
                                    <span class="badge badge-hijau">Disetujui</span>
                                @elseif ($pengajuan->status === 'ditolak')
                                    <span class="badge badge-merah">Ditolak</span>
                                @else
                                    <span class="badge badge-oranye">Menunggu</span>
                                @endif
                            </td>
                            <td style="min-width: 240px;">
                                @if (in_array(auth()->user()?->role, ['dosen', 'admin']))
                                <form
                                    action="{{ route('pengajuan.updateStatus', $pengajuan->id_pengajuan) }}"
                                    method="POST"
                                    data-konfirmasi="Simpan keputusan persetujuan untuk pengajuan ini?"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <div class="form-group" style="margin-bottom: 8px;">
                                        <input
                                            type="text"
                                            name="catatan_dosen"
                                            value="{{ old('catatan_dosen', $pengajuan->catatan_dosen) }}"
                                            class="form-control"
                                            placeholder="Catatan dosen (opsional)..."
                                        >
                                    </div>

                                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                        <button type="submit" name="status" value="disetujui" class="btn btn-primary btn-sm">
                                            Setujui
                                        </button>
                                        <button type="submit" name="status" value="ditolak" class="btn btn-danger btn-sm">
                                            Tolak
                                        </button>
                                    </div>
                                </form>
                                @else
                                    <div style="font-size: 13px; color: var(--teks-sekunder);">
                                        {{ $pengajuan->catatan_dosen ?: 'Menunggu keputusan dosen' }}
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Belum ada data pengajuan dosen pembimbing.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $pengajuans->links() }}
        </div>
    </div>
</div>
@endsection