@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h1>Edit Jadwal Bimbingan</h1>
            <p class="page-subtitle">Perbarui detail slot waktu bimbingan.</p>
        </div>
        <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">&larr; Kembali</a>
    </div>

    <div class="card" style="max-width: 800px;">
        <div class="card-body">
            <form action="{{ route('jadwal.update', $jadwal->id_jadwal) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label class="form-label">Tanggal Bimbingan</label>
                    <input type="date" name="tanggal" class="form-control" value="{{ \Carbon\Carbon::parse($jadwal->tanggal)->format('Y-m-d') }}" required>
                    @error('tanggal') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">Jam Mulai</label>
                        <input type="time" name="jam_mulai" class="form-control" value="{{ $jadwal->jam_mulai }}" required>
                        @error('jam_mulai') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jam Selesai</label>
                        <input type="time" name="jam_selesai" class="form-control" value="{{ $jadwal->jam_selesai }}" required>
                        @error('jam_selesai') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Metode Bimbingan</label>
                    <select name="metode" class="form-control" required>
                        <option value="online" {{ $jadwal->metode == 'online' ? 'selected' : '' }}>Online (Zoom/Gmeet)</option>
                        <option value="offline" {{ $jadwal->metode == 'offline' ? 'selected' : '' }}>Offline (Tatap Muka)</option>
                    </select>
                    @error('metode') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Lokasi / Link</label>
                    <input type="text" name="lokasi_atau_link" class="form-control" value="{{ $jadwal->lokasi_atau_link }}" required>
                    @error('lokasi_atau_link') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Status Slot</label>
                    <select name="status_slot" class="form-control" required>
                        <option value="tersedia" {{ $jadwal->status_slot == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="penuh" {{ $jadwal->status_slot == 'penuh' ? 'selected' : '' }}>Penuh</option>
                        <option value="selesai" {{ $jadwal->status_slot == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                    @error('status_slot') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div style="margin-top: 24px;">
                    <button type="submit" class="btn btn-primary">Update Jadwal</button>
                </div>
            </form>
        </div>
    </div>
@endsection