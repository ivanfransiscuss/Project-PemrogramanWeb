@extends('layouts.app')

@section('title', 'Logbook Bimbingan - PKM Center FIK UPNVJ')

@section('content')
    <div class="page-header">
        <div>
            <h1>Logbook Bimbingan PKM</h1>
            <p class="page-subtitle">Riwayat pertemuan dan catatan revisi antara mahasiswa dan dosen pembimbing.</p>
        </div>
        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            @if (Route::has('repositori.index'))
                <a href="{{ route('repositori.index') }}" class="btn btn-secondary">Buka Repositori PKM</a>
            @endif
            @if (auth()->user()->role === 'mahasiswa' && $kelompok)
                <a href="{{ route('logbook.create') }}" class="btn btn-primary">+ Tambah Logbook</a>
            @endif
        </div>
    </div>

    @if (auth()->user()->role === 'mahasiswa' && ! $kelompok)
        <div class="card">
            <h2 class="card-title" style="margin-bottom: 8px;">Belum Tergabung di Kelompok</h2>
            <p style="color: var(--teks-sekunder); margin-bottom: 14px;">
                Anda perlu membuat kelompok atau diterima sebagai anggota kelompok terlebih dahulu untuk mencatat logbook bimbingan.
            </p>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                @if (Route::has('kelompok.create'))
                    <a href="{{ route('kelompok.create') }}" class="btn btn-primary btn-sm">Buat Kelompok</a>
                @endif
                @if (Route::has('match.index'))
                    <a href="{{ route('match.index') }}" class="btn btn-secondary btn-sm">Cari Kelompok (PKM Match)</a>
                @endif
            </div>
        </div>
    @endif

    @if ($sedangEdit)
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Ubah Catatan Logbook</h2>
                <a href="{{ route('logbook.index') }}" class="btn btn-secondary btn-sm">Batal</a>
            </div>
            <form method="POST" action="{{ route('logbook.update', $sedangEdit->id) }}">
                @csrf
                @method('PUT')
                <div class="grid-2">
                    <div class="form-group">
                        <label for="tanggal_bimbingan" class="form-label">Tanggal Bimbingan</label>
                        <input type="date" id="tanggal_bimbingan" name="tanggal_bimbingan" class="form-control"
                               value="{{ old('tanggal_bimbingan', $sedangEdit->tanggal_bimbingan?->format('Y-m-d')) }}" required>
                        @error('tanggal_bimbingan')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="topik_pembahasan" class="form-label">Topik Pembahasan</label>
                        <input type="text" id="topik_pembahasan" name="topik_pembahasan" class="form-control"
                               value="{{ old('topik_pembahasan', $sedangEdit->topik_pembahasan) }}" required>
                        @error('topik_pembahasan')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label for="catatan_mahasiswa" class="form-label">Catatan Mahasiswa</label>
                    <textarea id="catatan_mahasiswa" name="catatan_mahasiswa" class="form-control" required>{{ old('catatan_mahasiswa', $sedangEdit->catatan_mahasiswa) }}</textarea>
                    @error('catatan_mahasiswa')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </form>
        </div>
    @endif

    @if ($sedangReview)
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Revisi Dosen: {{ $sedangReview->topik_pembahasan }}</h2>
                <a href="{{ route('logbook.index') }}" class="btn btn-secondary btn-sm">Batal</a>
            </div>
            <p class="form-hint" style="margin-bottom: 12px;">
                Kelompok: <strong>{{ $sedangReview->kelompok->nama_kelompok ?? '-' }}</strong> &middot;
                Tanggal: {{ $sedangReview->tanggal_bimbingan?->format('d M Y') }}
            </p>
            <form method="POST" action="{{ route('logbook.review', $sedangReview->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                <div class="form-group">
                    <label for="catatan_revisi_dosen" class="form-label">Catatan Revisi Dosen</label>
                    <textarea id="catatan_revisi_dosen" name="catatan_revisi_dosen" class="form-control" required>{{ old('catatan_revisi_dosen', $sedangReview->catatan_revisi_dosen) }}</textarea>
                    @error('catatan_revisi_dosen')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label for="status" class="form-label">Status Bimbingan</label>
                        <select id="status" name="status" class="form-control" required>
                            <option value="menunggu_review" @selected(old('status', $sedangReview->status) === 'menunggu_review')>Menunggu Review</option>
                            <option value="revisi" @selected(old('status', $sedangReview->status) === 'revisi')>Perlu Revisi</option>
                            <option value="disetujui" @selected(old('status', $sedangReview->status) === 'disetujui')>Disetujui</option>
                        </select>
                        @error('status')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="file_revisi" class="form-label">Unggah Berkas Revisi (Opsional)</label>
                        <input type="file" id="file_revisi" name="file_revisi" class="form-control" accept=".pdf,.doc,.docx">
                        <span class="form-hint">PDF, DOC, atau DOCX maksimal 2 MB.</span>
                        @error('file_revisi')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Simpan Review</button>
            </form>
        </div>
    @endif

    <div class="card">
        <form method="GET" action="{{ route('logbook.index') }}" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
            <select name="status" class="form-control" style="max-width: 240px;">
                <option value="">Semua Status</option>
                <option value="menunggu_review" @selected(request('status') === 'menunggu_review')>Menunggu Review</option>
                <option value="revisi" @selected(request('status') === 'revisi')>Perlu Revisi</option>
                <option value="disetujui" @selected(request('status') === 'disetujui')>Disetujui</option>
            </select>
            <button type="submit" class="btn btn-secondary">Filter</button>
            @if (request('status'))
                <a href="{{ route('logbook.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kelompok &amp; Topik</th>
                    <th>Catatan Mahasiswa</th>
                    <th>Revisi Dosen</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarLogbook as $item)
                    <tr>
                        <td style="white-space: nowrap;">{{ $item->tanggal_bimbingan?->format('d M Y') }}</td>
                        <td>
                            <strong style="color: var(--teks-utama);">{{ $item->topik_pembahasan }}</strong>
                            <div class="form-hint">
                                {{ $item->kelompok->nama_kelompok ?? '-' }} &middot;
                                Dospem: {{ $item->dosen->name ?? 'Belum ditentukan' }}
                            </div>
                        </td>
                        <td>{{ $item->catatan_mahasiswa }}</td>
                        <td>
                            {{ $item->catatan_revisi_dosen ?? 'Belum ada catatan revisi.' }}
                            @if ($item->file_revisi)
                                <div style="margin-top: 6px;">
                                    <a href="{{ route('logbook.download', $item->id) }}" class="btn btn-secondary btn-sm">Unduh Berkas Revisi</a>
                                </div>
                            @endif
                        </td>
                        <td>
                            @if ($item->status === 'disetujui')
                                <span class="badge badge-hijau">Disetujui</span>
                            @elseif ($item->status === 'revisi')
                                <span class="badge badge-merah">Perlu Revisi</span>
                            @else
                                <span class="badge badge-oranye">Menunggu Review</span>
                            @endif
                        </td>
                        <td>
                            <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                                @if (auth()->user()->role === 'dosen')
                                    <a href="{{ route('logbook.index', ['review' => $item->id]) }}" class="btn btn-primary btn-sm">Beri Revisi</a>
                                @else
                                    <a href="{{ route('logbook.index', ['edit' => $item->id]) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                    <form method="POST" action="{{ route('logbook.destroy', $item->id) }}"
                                          data-konfirmasi="Yakin ingin menghapus catatan logbook ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Belum ada riwayat logbook bimbingan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $daftarLogbook->links() }}
@endsection