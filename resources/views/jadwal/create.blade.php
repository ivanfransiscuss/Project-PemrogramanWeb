@extends('layouts.app')

@section('content')
<div class="content-container">
    <div class="page-header">
        <div>
            <h1>Tambah Jadwal Bimbingan</h1>
            <p class="page-subtitle">Buka slot waktu baru untuk bimbingan mahasiswa.</p>
        </div>
        <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">&larr; Kembali</a>
    </div>

    <div class="card" style="max-width: 800px;">
        <div class="card-body">
            <form action="{{ route('jadwal.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label class="form-label">Tanggal Bimbingan</label>
                    <input type="date" name="tanggal" class="form-control" required min="{{ date('Y-m-d') }}">
                    @error('tanggal') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">Jam Mulai</label>
                        <input type="time" name="jam_mulai" class="form-control" required>
                        @error('jam_mulai') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jam Selesai</label>
                        <input type="time" name="jam_selesai" class="form-control" required>
                        @error('jam_selesai') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Metode Bimbingan</label>
                    <select name="metode" class="form-control" required>
                        <option value="" disabled selected>-- Pilih Metode --</option>
                        <option value="online">Online (Zoom/Gmeet)</option>
                        <option value="offline">Offline (Tatap Muka)</option>
                    </select>
                    @error('metode') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Lokasi / Link</label>
                    <input type="text" name="lokasi_atau_link" class="form-control" placeholder="Contoh: Ruang 302 FIK atau https://zoom.us/..." required>
                    <span class="form-hint">Jika online, masukkan link Zoom/Gmeet. Jika offline, masukkan nama ruangan.</span>
                    @error('lokasi_atau_link') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div style="margin-top: 24px;">
                    <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection