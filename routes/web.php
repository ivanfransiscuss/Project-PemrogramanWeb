<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\UjiCobaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingBimbinganController;
use App\Http\Controllers\JadwalDosenController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\PengajuanDospemController;

Route::get('/', function () {
    if (auth()->check()) {
        return Route::has('dashboard')
            ? redirect()->route('dashboard')
            : redirect()->route('beranda.sementara');
    }

    return redirect()->route('login');
});

Route::get('/uji-coba', [UjiCobaController::class, 'index'])->name('uji-coba.index');

Route::get('/uji-a', fn () => 'halaman A');

// ===== Nindira: PKM Match & To-Do List =====
Route::middleware('auth')->group(function () {
    // PKM Match (feed postingan)
    Route::get('/match', [\App\Http\Controllers\PostinganController::class, 'index'])->name('match.index');
    Route::post('/match', [\App\Http\Controllers\PostinganController::class, 'store'])->name('match.store');
    Route::get('/match/{postingan}', [\App\Http\Controllers\PostinganController::class, 'show'])->name('match.show');
    Route::post('/match/{postingan}/balas', [\App\Http\Controllers\PostinganController::class, 'balas'])->name('match.balas');
    Route::patch('/match/{postingan}/selesai', [\App\Http\Controllers\PostinganController::class, 'selesai'])->name('match.selesai');
    Route::delete('/match/{postingan}', [\App\Http\Controllers\PostinganController::class, 'destroy'])->name('match.destroy');

    // Kelompok
    Route::get('/kelompok/buat', [\App\Http\Controllers\KelompokController::class, 'create'])->name('kelompok.create');
    Route::post('/kelompok', [\App\Http\Controllers\KelompokController::class, 'store'])->name('kelompok.store');
    Route::get('/kelompok/{kelompok}', [\App\Http\Controllers\KelompokController::class, 'show'])->name('kelompok.show');
    Route::post('/kelompok/{kelompok}/gabung', [\App\Http\Controllers\KelompokController::class, 'gabung'])->name('kelompok.gabung');
    Route::patch('/kelompok/{kelompok}/anggota/{anggota}/status', [\App\Http\Controllers\KelompokController::class, 'updateStatus'])->name('kelompok.anggota.status');
    Route::patch('/kelompok/{kelompok}/anggota/{anggota}/peran', [\App\Http\Controllers\KelompokController::class, 'updatePeran'])->name('kelompok.anggota.peran');

    // To-Do List
    Route::get('/todo', [\App\Http\Controllers\TodoController::class, 'index'])->name('todo.index');
    Route::post('/todo', [\App\Http\Controllers\TodoController::class, 'store'])->name('todo.store');
    Route::patch('/todo/{todo}/status', [\App\Http\Controllers\TodoController::class, 'status'])->name('todo.status');
    Route::put('/todo/{todo}', [\App\Http\Controllers\TodoController::class, 'update'])->name('todo.update');
    Route::delete('/todo/{todo}', [\App\Http\Controllers\TodoController::class, 'destroy'])->name('todo.destroy');

    Route::get('/booking', [BookingBimbinganController::class, 'index'])->name('booking.index');
    Route::get('/booking/create/{jadwal_id}', [BookingBimbinganController::class, 'create'])->name('booking.create');
    Route::post('/booking', [BookingBimbinganController::class, 'store'])->name('booking.store');
    Route::put('/booking/{id_bimbingan}/status', [BookingBimbinganController::class, 'updateStatus'])->name('booking.updateStatus');

    Route::get('/jadwal', [JadwalDosenController::class, 'index'])->name('jadwal.index');
    Route::get('/jadwal/create', [JadwalDosenController::class, 'create'])->name('jadwal.create');
    Route::post('/jadwal', [JadwalDosenController::class, 'store'])->name('jadwal.store');
    Route::get('/jadwal/{id_jadwal}/edit', [JadwalDosenController::class, 'edit'])->name('jadwal.edit');
    Route::put('/jadwal/{id_jadwal}', [JadwalDosenController::class, 'update'])->name('jadwal.update');
    Route::delete('/jadwal/{id_jadwal}', [JadwalDosenController::class, 'destroy'])->name('jadwal.destroy');
});

// Menu "Kelompok & To-Do" di layout memakai route kelompok.index, diarahkan ke feed PKM Match
Route::middleware('auth')->get('/kelompok', fn () => redirect()->route('match.index'))->name('kelompok.index');

// tinna: dospem dan pengajuan dospem
Route::middleware('auth')->group(function () {
    Route::prefix('dosen')->name('dosen.')->group(function () {
        Route::get('/', [DosenController::class, 'index'])->name('index');
        Route::get('/{dosen}', [DosenController::class, 'show'])->name('show');
    });

    Route::prefix('pengajuan')->name('pengajuan.')->group(function () {
        Route::get('/create', [PengajuanDospemController::class, 'create'])->name('create');
        Route::post('/', [PengajuanDospemController::class, 'store'])->name('store');
        Route::get('/persetujuan', [PengajuanDospemController::class, 'persetujuan'])->name('persetujuan');
        Route::patch('/{pengajuan}/status', [PengajuanDospemController::class, 'updateStatus'])->name('updateStatus');
    });
});

// ===== Ivan: Autentikasi, Profil, & FAQ =====
Route::get('/faq', [ProfilController::class, 'faq'])->name('faq');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/beranda', function () {
        return view('auth.beranda-sementara');
    })->name('beranda.sementara');

    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');
});

// ===== Bram: Dashboard, Repositori, & Logbook =====
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/repositori', [\App\Http\Controllers\RepositoriController::class, 'index'])->name('repositori.index');
    Route::post('/repositori', [\App\Http\Controllers\RepositoriController::class, 'store'])->name('repositori.store');
    Route::put('/repositori/{repositori}', [\App\Http\Controllers\RepositoriController::class, 'update'])->name('repositori.update');
    Route::get('/repositori/{repositori}/unduh', [\App\Http\Controllers\RepositoriController::class, 'download'])->name('repositori.download');
    Route::delete('/repositori/{repositori}', [\App\Http\Controllers\RepositoriController::class, 'destroy'])->name('repositori.destroy');
    Route::get('/logbook', [\App\Http\Controllers\LogbookController::class, 'index'])->name('logbook.index');
    Route::get('/logbook/buat', [\App\Http\Controllers\LogbookController::class, 'create'])->name('logbook.create');
    Route::post('/logbook', [\App\Http\Controllers\LogbookController::class, 'store'])->name('logbook.store');
    Route::put('/logbook/{logbook}', [\App\Http\Controllers\LogbookController::class, 'update'])->name('logbook.update');
    Route::patch('/logbook/{logbook}/review', [\App\Http\Controllers\LogbookController::class, 'review'])->name('logbook.review');
    Route::get('/logbook/{logbook}/unduh', [\App\Http\Controllers\LogbookController::class, 'download'])->name('logbook.download');
    Route::delete('/logbook/{logbook}', [\App\Http\Controllers\LogbookController::class, 'destroy'])->name('logbook.destroy');
});