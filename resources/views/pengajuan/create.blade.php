@extends('layouts.app')

@section('title', 'Pengajuan Judul & Dosen Pembimbing - PKM Center FIK UPNVJ')

@section('content')
<div class="content-container">
    <div class="page-header">
        <div>
            <h1>Formulir Pengajuan Judul &amp; Dosen Pembimbing</h1>
            <p class="page-subtitle">Ajukan rencana judul proposal PKM beserta dosen pembimbing pilihan kelompok.</p>
        </div>
        <div>
            <a href="{{ route('dosen.index') }}" class="btn btn-secondary">Kembali ke Direktori</a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-error">
            <div>
                <strong>Periksa kembali inputan Anda:</strong>
                <ul style="padding-left: 18px; margin-top: 4px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" class="alert-close" aria-label="Tutup">&times;</button>
        </div>
    @endif

    <div class="card" style="max-width: 760px;">
        <form action="{{ route('pengajuan.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="kelompok_id" class="form-label">Kelompok PKM</label>
                <select name="kelompok_id" id="kelompok_id" class="form-control" required>
                    <option value="">-- Pilih Kelompok --</option>
                    @foreach ($kelompoks as $kelompok)
                        <option value="{{ $kelompok->id }}" {{ old('kelompok_id') == $kelompok->id ? 'selected' : '' }}>
                            {{ $kelompok->nama_kelompok }} ({{ $kelompok->skema_pkm }})
                        </option>
                    @endforeach
                </select>
                @error('kelompok_id')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="dosen_id" class="form-label">Dosen Pembimbing</label>
                @php $chosenDosen = old('dosen_id', $selectedDosenId); @endphp
                <select name="dosen_id" id="dosen_id" class="form-control" required>
                    <option value="">-- Pilih Dosen Pembimbing --</option>
                    @foreach ($dosens as $dosen)
                        @php
                            $dosenUserId = $dosen->user_id ?? $dosen->id;
                            $namaDosen   = $dosen->user->name ?? $dosen->name ?? 'Dosen #' . $dosenUserId;
                            $terpakai    = $terpakaiPerDosen[$dosenUserId] ?? 0;
                            $sisaKuota   = max(0, ($dosen->kuota_bimbingan ?? 0) - $terpakai);
                            $keahlian    = $dosen->bidang_keahlian
                                ? \Illuminate\Support\Str::limit($dosen->bidang_keahlian, 40)
                                : null;
                        @endphp
                        <option 
                            value="{{ $dosenUserId }}" 
                            {{ (string) old('dosen_id', $selectedDosenId ?? '') === (string) $dosenUserId ? 'selected' : '' }}
                            {{ $sisaKuota <= 0 ? 'disabled' : '' }}
                        >
                            {{ $namaDosen }}@if ($keahlian) - {{ $keahlian }}@endif (Sisa kuota: {{ $sisaKuota }})
                        </option>
                    @endforeach
                </select>
                @error('dosen_id')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="judul_proposal" class="form-label">Judul Proposal</label>
                <input
                    type="text"
                    name="judul_proposal"
                    id="judul_proposal"
                    value="{{ old('judul_proposal') }}"
                    class="form-control"
                    placeholder="Masukkan judul proposal PKM"
                    required
                >
                @error('judul_proposal')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="abstract_singkat" class="form-label">Abstrak Singkat</label>
                <textarea
                    name="abstract_singkat"
                    id="abstract_singkat"
                    class="form-control"
                    placeholder="Tuliskan ringkasan latar belakang, solusi, dan luaran proposal..."
                    required
                >{{ old('abstract_singkat') }}</textarea>
                <span class="form-hint">Jelaskan garis besar ide proposal secara ringkas dan jelas.</span>
                @error('abstract_singkat')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                <a href="{{ route('dosen.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Kirim Pengajuan</button>
            </div>
        </form>
    </div>
</div>
@endsection