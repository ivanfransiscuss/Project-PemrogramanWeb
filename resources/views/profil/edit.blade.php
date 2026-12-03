@extends('layouts.app')

@section('title', $profilBelumLengkap ? 'Lengkapi Biodata Awal - PKM Center FIK UPNVJ' : 'Edit Profil - PKM Center FIK UPNVJ')

@section('content')
<div class="page-header">
    <div>
        <h1>{{ $profilBelumLengkap ? 'Lengkapi Biodata Awal' : 'Edit Profil Pengguna' }}</h1>
        <p class="page-subtitle">
            @if ($user->role === 'dosen')
                Kelola data akun dan informasi pembimbing akademik Anda pada PKM Center FIK UPNVJ.
            @else
                Kelola data akun dan informasi biodata mahasiswa Anda pada PKM Center FIK UPNVJ.
            @endif
        </p>
    </div>
    <span class="badge badge-hijau">
        {{ $user->role === 'dosen' ? 'Dosen Pembimbing' : 'Mahasiswa' }}
    </span>
</div>

@if ($profilBelumLengkap)
    <div class="card" style="border-left: 4px solid var(--warna-aksen-tombol);">
        <div class="card-body">
            <strong>Biodata Anda belum lengkap.</strong>
            Silakan lengkapi formulir di bawah ini terlebih dahulu agar data Anda tercatat lengkap di sistem PKM Center.
        </div>
    </div>
@endif

<div class="card">
    <div class="card-header">
        <h2 class="card-title">
            Data Akun &amp; Biodata {{ $user->role === 'dosen' ? 'Dosen' : 'Mahasiswa' }}
        </h2>
    </div>

    <div class="card-body">
        <form action="{{ route('profil.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid-2">
                <div class="form-group">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control"
                        value="{{ old('name', $user->name) }}"
                        maxlength="100"
                        required
                    >
                    @error('name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email Kampus</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email', $user->email) }}"
                        maxlength="255"
                        required
                    >
                    <span class="form-hint">
                        {{ $user->role === 'dosen' ? 'Wajib menggunakan domain @upnvj.ac.id.' : 'Wajib menggunakan domain @mahasiswa.upnvj.ac.id.' }}
                    </span>
                    @error('email')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            @if ($user->role === 'dosen')
                <div class="grid-2">
                    <div class="form-group">
                        <label for="nidn" class="form-label">NIDN</label>
                        <input
                            type="text"
                            id="nidn"
                            name="nidn"
                            class="form-control"
                            value="{{ old('nidn', $profil?->nidn) }}"
                            placeholder="Contoh: 0031089303"
                            maxlength="20"
                            required
                        >
                        @error('nidn')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="kuota_bimbingan" class="form-label">Kuota Bimbingan</label>
                        <input
                            type="number"
                            id="kuota_bimbingan"
                            name="kuota_bimbingan"
                            class="form-control"
                            value="{{ old('kuota_bimbingan', $profil?->kuota_bimbingan ?? 5) }}"
                            min="1"
                            max="50"
                            required
                        >
                        <span class="form-hint">Jumlah maksimal kelompok PKM yang dapat dibimbing (1–50).</span>
                        @error('kuota_bimbingan')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="bidang_keahlian" class="form-label">Bidang Keahlian</label>
                    <input
                        type="text"
                        id="bidang_keahlian"
                        name="bidang_keahlian"
                        class="form-control"
                        value="{{ old('bidang_keahlian', $profil?->bidang_keahlian) }}"
                        placeholder="Contoh: Data Mining; Machine Learning; Pemrograman Web"
                        maxlength="255"
                        required
                    >
                    <span class="form-hint">Pisahkan beberapa bidang keahlian dengan tanda titik koma (;).</span>
                    @error('bidang_keahlian')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            @else
                <div class="grid-2">
                    <div class="form-group">
                        <label for="nim" class="form-label">NIM</label>
                        <input
                            type="text"
                            id="nim"
                            name="nim"
                            class="form-control"
                            value="{{ old('nim', $profil?->nim) }}"
                            placeholder="Contoh: 2510514014"
                            maxlength="15"
                            required
                        >
                        @error('nim')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="angkatan" class="form-label">Tahun Angkatan</label>
                        <input
                            type="number"
                            id="angkatan"
                            name="angkatan"
                            class="form-control"
                            value="{{ old('angkatan', $profil?->angkatan) }}"
                            placeholder="Contoh: 2025"
                            min="2000"
                            max="{{ date('Y') + 1 }}"
                            required
                        >
                        @error('angkatan')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="prodi" class="form-label">Program Studi</label>
                        <input
                            type="text"
                            id="prodi"
                            name="prodi"
                            class="form-control"
                            list="daftar-prodi-fik"
                            value="{{ old('prodi', $profil?->prodi) }}"
                            placeholder="Contoh: S1 Sains Data"
                            maxlength="100"
                            required
                        >
                        <datalist id="daftar-prodi-fik">
                            <option value="S1 Sains Data"></option>
                            <option value="S1 Informatika"></option>
                            <option value="S1 Sistem Informasi"></option>
                            <option value="D3 Sistem Informasi"></option>
                        </datalist>
                        @error('prodi')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="no_hp" class="form-label">Nomor HP / WhatsApp (Opsional)</label>
                        <input
                            type="text"
                            id="no_hp"
                            name="no_hp"
                            class="form-control"
                            value="{{ old('no_hp', $profil?->no_hp) }}"
                            placeholder="Contoh: 081234567890"
                            maxlength="20"
                        >
                        @error('no_hp')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="minat_bidang" class="form-label">Minat Bidang / Keahlian (Opsional)</label>
                    <input
                        type="text"
                        id="minat_bidang"
                        name="minat_bidang"
                        class="form-control"
                        value="{{ old('minat_bidang', $profil?->minat_bidang) }}"
                        placeholder="Contoh: Data Engineer; Analisis Data; Desain Antarmuka"
                        maxlength="255"
                    >
                    @error('minat_bidang')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            @endif

            <button type="submit" class="btn btn-primary">
                {{ $profilBelumLengkap ? 'Simpan Biodata Awal' : 'Simpan Perubahan Profil' }}
            </button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Ubah Kata Sandi</h2>
    </div>

    <div class="card-body">
        <form action="{{ route('profil.password') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="current-password" class="form-label">Kata Sandi Saat Ini</label>
                <div class="input-password-wrap">
                    <input
                        type="password"
                        id="current-password"
                        name="current_password"
                        class="form-control"
                        placeholder="Masukkan kata sandi saat ini"
                        required
                    >
                    <button
                        type="button"
                        class="btn-toggle-password"
                        data-toggle-password="current-password"
                        aria-pressed="false"
                    >
                        Lihat
                    </button>
                </div>
                @error('current_password')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label for="new-password" class="form-label">Kata Sandi Baru</label>
                    <div class="input-password-wrap">
                        <input
                            type="password"
                            id="new-password"
                            name="password"
                            class="form-control"
                            placeholder="Minimal 8 karakter"
                            required
                        >
                        <button
                            type="button"
                            class="btn-toggle-password"
                            data-toggle-password="new-password"
                            aria-pressed="false"
                        >
                            Lihat
                        </button>
                    </div>
                    <span class="form-hint">Minimal 8 karakter.</span>
                    @error('password')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="confirm-new-password" class="form-label">Ulangi Kata Sandi Baru</label>
                    <div class="input-password-wrap">
                        <input
                            type="password"
                            id="confirm-new-password"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Ketik ulang kata sandi baru"
                            required
                        >
                        <button
                            type="button"
                            class="btn-toggle-password"
                            data-toggle-password="confirm-new-password"
                            aria-pressed="false"
                        >
                            Lihat
                        </button>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-secondary">Perbarui Kata Sandi</button>
        </form>
    </div>
</div>
@endsection
