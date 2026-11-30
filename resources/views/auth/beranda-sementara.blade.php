@extends('layouts.app')

@section('title', 'Beranda Sementara - PKM Center FIK UPNVJ')

@section('content')
@php
    $pengguna = auth()->user();
    $sudahIsiProfil = $pengguna->role === 'dosen'
        ? $pengguna->profilDosen()->exists()
        : $pengguna->profilMahasiswa()->exists();
@endphp

<div class="page-header">
    <div>
        <h1>Selamat Datang, {{ $pengguna->name }}</h1>
        <p class="page-subtitle">Halaman beranda pengujian sementara untuk modul Autentikasi (Tahap 4).</p>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Ringkasan Sesi Akun</h2>
        <span class="badge badge-hijau">
            {{ $pengguna->role === 'dosen' ? 'Dosen Pembimbing' : 'Mahasiswa' }}
        </span>
    </div>

    <div class="card-body">
        <div class="table-wrapper">
            <table class="table">
                <tbody>
                    <tr>
                        <th>Nama Lengkap</th>
                        <td>{{ $pengguna->name }}</td>
                    </tr>
                    <tr>
                        <th>Email Kampus</th>
                        <td>{{ $pengguna->email }}</td>
                    </tr>
                    <tr>
                        <th>Peran</th>
                        <td>{{ $pengguna->role === 'dosen' ? 'Dosen Pembimbing' : 'Mahasiswa' }}</td>
                    </tr>
                    <tr>
                        <th>Status Biodata</th>
                        <td>
                            @if ($sudahIsiProfil)
                                <span class="badge badge-hijau">Sudah Lengkap</span>
                            @else
                                <span class="badge badge-oranye">Belum Diisi (Dilengkapi pada Tahap 5)</span>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
