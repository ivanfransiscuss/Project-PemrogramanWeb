@extends('layouts.app')

@section('title', 'Tambah Logbook - PKM Center FIK UPNVJ')

@section('content')
    <div class="page-header">
        <div>
            <h1>Catat Pertemuan Bimbingan</h1>
            <p class="page-subtitle">Kelompok: <strong>{{ $kelompok->nama_kelompok }}</strong> ({{ $kelompok->skema_pkm }})</p>
        </div>
        <a href="{{ route('logbook.index') }}" class="btn btn-secondary">Kembali ke Logbook</a>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('logbook.store') }}">
            @csrf

            <div class="grid-2">
                <div class="form-group">
                    <label for="tanggal_bimbingan" class="form-label">Tanggal Pertemuan</label>
                    <input type="date" id="tanggal_bimbingan" name="tanggal_bimbingan" class="form-control"
                           value="{{ old('tanggal_bimbingan', date('Y-m-d')) }}" required>
                    @error('tanggal_bimbingan')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="dosen_id" class="form-label">Dosen Pembimbing</label>
                    <select id="dosen_id" name="dosen_id" class="form-control">
                        <option value="">-- Pilih Dosen Pembimbing --</option>
                        @foreach ($daftarDosen as $dosen)
                            <option value="{{ $dosen->id }}"
                                @selected(old('dosen_id', $kelompok->dosen_pembimbing_id) == $dosen->id)>
                                {{ $dosen->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('dosen_id')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="topik_pembahasan" class="form-label">Topik Pembahasan</label>
                <input type="text" id="topik_pembahasan" name="topik_pembahasan" class="form-control"
                       value="{{ old('topik_pembahasan') }}"
                       placeholder="Contoh: Konsultasi Bab 1 Pendahuluan &amp; Metode Pelaksanaan" required>
                @error('topik_pembahasan')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="catatan_mahasiswa" class="form-label">Ringkasan Hasil Pertemuan / Progres</label>
                <textarea id="catatan_mahasiswa" name="catatan_mahasiswa" class="form-control"
                          placeholder="Tuliskan poin pembahasan dan progres proposal pada pertemuan ini..." required>{{ old('catatan_mahasiswa') }}</textarea>
                @error('catatan_mahasiswa')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Simpan Logbook</button>
        </form>
    </div>
@endsection