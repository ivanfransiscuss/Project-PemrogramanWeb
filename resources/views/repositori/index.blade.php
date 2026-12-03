@extends('layouts.app')

@section('title', 'Repositori PKM - PKM Center FIK UPNVJ')

@section('content')
    <div class="page-header">
        <div>
            <h1>Repositori Proposal &amp; Template PKM</h1>
            <p class="page-subtitle">Unduh template proposal resmi dan contoh proposal PKM tahun sebelumnya.</p>
        </div>
        @if (Route::has('logbook.index'))
            <a href="{{ route('logbook.index') }}" class="btn btn-secondary">Buka Logbook Bimbingan</a>
        @endif
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">{{ $sedangEdit ? 'Ubah Dokumen Repositori' : 'Unggah Dokumen Baru' }}</h2>
            @if ($sedangEdit)
                <a href="{{ route('repositori.index') }}" class="btn btn-secondary btn-sm">Batal Edit</a>
            @endif
        </div>

        <form method="POST"
              action="{{ $sedangEdit ? route('repositori.update', $sedangEdit->id) : route('repositori.store') }}"
              enctype="multipart/form-data">
            @csrf
            @if ($sedangEdit)
                @method('PUT')
            @endif

            <div class="grid-2">
                <div class="form-group">
                    <label for="judul" class="form-label">Judul Dokumen</label>
                    <input type="text" id="judul" name="judul" class="form-control"
                           value="{{ old('judul', $sedangEdit?->judul) }}"
                           placeholder="Contoh: Template PKM-KC 2026" required>
                    @error('judul')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="kategori" class="form-label">Kategori</label>
                    <select id="kategori" name="kategori" class="form-control" required>
                        @if (auth()->user()->role === 'dosen')
                            <option value="template" @selected(old('kategori', $sedangEdit?->kategori) === 'template')>Template Proposal</option>
                        @endif
                        <option value="contoh_proposal" @selected(old('kategori', $sedangEdit?->kategori) === 'contoh_proposal')>Contoh Tahun Sebelumnya</option>
                    </select>
                    @error('kategori')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="skema_pkm" class="form-label">Skema PKM</label>
                    <select id="skema_pkm" name="skema_pkm" class="form-control" required>
                        @foreach ($daftarSkema as $kode => $namaSkema)
                            <option value="{{ $kode }}" @selected(old('skema_pkm', $sedangEdit?->skema_pkm) === $kode)>
                                {{ $kode }} - {{ $namaSkema }}
                            </option>
                        @endforeach
                    </select>
                    @error('skema_pkm')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="tahun" class="form-label">Tahun (Opsional)</label>
                    <input type="number" id="tahun" name="tahun" class="form-control"
                           value="{{ old('tahun', $sedangEdit?->tahun ?? date('Y')) }}"
                           min="2015" max="2030">
                    @error('tahun')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="deskripsi" class="form-label">Deskripsi Singkat (Opsional)</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control"
                          placeholder="Keterangan isi template atau ringkasan contoh proposal">{{ old('deskripsi', $sedangEdit?->deskripsi) }}</textarea>
                @error('deskripsi')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="berkas" class="form-label">
                    Berkas Dokumen {{ $sedangEdit ? '(Kosongkan jika tidak diganti)' : '' }}
                </label>
                <input type="file" id="berkas" name="berkas" class="form-control"
                       accept=".pdf,.doc,.docx" {{ $sedangEdit ? '' : 'required' }}>
                <span class="form-hint">Format yang didukung: PDF, DOC, atau DOCX (maksimal 2 MB).</span>
                @error('berkas')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                {{ $sedangEdit ? 'Simpan Perubahan' : 'Unggah ke Repositori' }}
            </button>
        </form>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('repositori.index') }}" class="grid-4" style="align-items: end;">
            <div class="form-group" style="margin-bottom: 0;">
                <label for="cari" class="form-label">Cari Judul</label>
                <input type="text" id="cari" name="cari" class="form-control"
                       value="{{ request('cari') }}" placeholder="Kata kunci...">
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label for="filter_kategori" class="form-label">Kategori</label>
                <select id="filter_kategori" name="kategori" class="form-control">
                    <option value="">Semua Kategori</option>
                    <option value="template" @selected(request('kategori') === 'template')>Template Proposal</option>
                    <option value="contoh_proposal" @selected(request('kategori') === 'contoh_proposal')>Contoh Tahun Sebelumnya</option>
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label for="filter_skema" class="form-label">Skema PKM</label>
                <select id="filter_skema" name="skema_pkm" class="form-control">
                    <option value="">Semua Skema</option>
                    @foreach ($daftarSkema as $kode => $namaSkema)
                        <option value="{{ $kode }}" @selected(request('skema_pkm') === $kode)>{{ $kode }}</option>
                    @endforeach
                </select>
            </div>

            <div style="display: flex; gap: 8px;">
                <button type="submit" class="btn btn-secondary">Filter</button>
                @if (request()->hasAny(['cari', 'kategori', 'skema_pkm']))
                    <a href="{{ route('repositori.index') }}" class="btn btn-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>Judul &amp; Deskripsi</th>
                    <th>Kategori</th>
                    <th>Skema</th>
                    <th>Tahun</th>
                    <th>Pengunggah</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarRepositori as $item)
                    <tr>
                        <td>
                            <strong style="color: var(--teks-utama);">{{ $item->judul }}</strong>
                            @if ($item->deskripsi)
                                <div class="form-hint">{{ $item->deskripsi }}</div>
                            @endif
                        </td>
                        <td>
                            @if ($item->kategori === 'template')
                                <span class="badge badge-hijau">Template</span>
                            @else
                                <span class="badge badge-oranye">Contoh Proposal</span>
                            @endif
                        </td>
                        <td><span class="badge">{{ $item->skema_pkm }}</span></td>
                        <td>{{ $item->tahun ?? '-' }}</td>
                        <td>{{ $item->uploader->name ?? '-' }}</td>
                        <td>
                            <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                                <a href="{{ route('repositori.download', $item->id) }}" class="btn btn-primary btn-sm">Unduh</a>
                                @if ($item->uploaded_by === auth()->id() || auth()->user()->role === 'dosen')
                                    <a href="{{ route('repositori.index', ['edit' => $item->id]) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                    <form method="POST" action="{{ route('repositori.destroy', $item->id) }}"
                                          data-konfirmasi="Yakin ingin menghapus dokumen ini?">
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
                        <td colspan="6">Belum ada dokumen di repositori PKM.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $daftarRepositori->links() }}
@endsection