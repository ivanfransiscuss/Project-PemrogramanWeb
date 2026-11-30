@extends('layouts.app')

@section('title', 'Daftar Akun - PKM Center FIK UPNVJ')

@section('content')
<div class="card auth-card">
    <div class="card-header">
        <div>
            <h1 class="card-title">Daftar Akun PKM Center</h1>
            <p class="page-subtitle">Buat akun baru untuk mahasiswa atau dosen pembimbing FIK UPNVJ.</p>
        </div>
    </div>

    <div class="card-body">
        <form action="{{ route('register.proses') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="role" class="form-label">Daftar Sebagai</label>
                <select id="role" name="role" class="form-control" required>
                    <option value="mahasiswa" {{ old('role', 'mahasiswa') === 'mahasiswa' ? 'selected' : '' }}>
                        Mahasiswa
                    </option>
                    <option value="dosen" {{ old('role') === 'dosen' ? 'selected' : '' }}>
                        Dosen Pembimbing
                    </option>
                </select>
                @error('role')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    maxlength="100"
                    required
                >
                @error('name')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email UPNVJ</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    placeholder="contoh: 2510514014@mahasiswa.upnvj.ac.id"
                    required
                >
                <span class="form-hint">
                    Aturan domain: Mahasiswa wajib memakai <strong>@mahasiswa.upnvj.ac.id</strong>,
                    sedangkan Dosen wajib memakai <strong>@upnvj.ac.id</strong>.
                </span>
                @error('email')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="register-password" class="form-label">Kata Sandi</label>
                <div class="input-password-wrap">
                    <input
                        type="password"
                        id="register-password"
                        name="password"
                        class="form-control"
                        placeholder="Minimal 8 karakter"
                        required
                    >
                    <button
                        type="button"
                        class="btn-toggle-password"
                        data-toggle-password="register-password"
                        aria-pressed="false"
                    >
                        Lihat
                    </button>
                </div>
                @error('password')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="register-password-confirmation" class="form-label">Ulangi Kata Sandi</label>
                <div class="input-password-wrap">
                    <input
                        type="password"
                        id="register-password-confirmation"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Ketik ulang kata sandi"
                        required
                    >
                    <button
                        type="button"
                        class="btn-toggle-password"
                        data-toggle-password="register-password-confirmation"
                        aria-pressed="false"
                    >
                        Lihat
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Daftar Akun</button>
        </form>

        <p class="page-subtitle" style="margin-top: 16px; text-align: center;">
            Sudah punya akun?
            <a href="{{ route('login') }}">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection
