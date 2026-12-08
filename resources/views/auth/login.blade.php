@extends('layouts.app')

@section('title', 'Masuk - PKM Center FIK UPNVJ')

@section('content')
<div class="card auth-card">
    <div class="card-header">
        <div>
            <h1 class="card-title">Masuk ke PKM Center</h1>
            <p class="page-subtitle">Gunakan akun email kampus UPNVJ yang sudah terdaftar.</p>
        </div>
    </div>

    <div class="card-body">
        <form action="{{ route('login.proses') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email" class="form-label">Email Kampus</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    placeholder="nim@mahasiswa.upnvj.ac.id"
                    required
                    autofocus
                >
                @error('email')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="login-password" class="form-label">Kata Sandi</label>
                <div class="input-password-wrap">
                    <input
                        type="password"
                        id="login-password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan kata sandi"
                        required
                    >
                    <button
                        type="button"
                        class="btn-toggle-password"
                        data-toggle-password="login-password"
                        aria-pressed="false"
                    >
                        Lihat
                    </button>
                </div>
                @error('password')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Masuk</button>
        </form>

        <p class="page-subtitle" style="margin-top: 16px; text-align: center;">
            Akses khusus sivitas akademika FIK UPNVJ (<code>@mahasiswa.upnvj.ac.id</code> / <code>@upnvj.ac.id</code>).
        </p>
    </div>
</div>
@endsection
