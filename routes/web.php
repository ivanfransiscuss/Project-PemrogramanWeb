<?php

use App\Http\Controllers\UjiCobaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingBimbinganController;
use App\Http\Controllers\JadwalDosenController;
use App\Http\Controllers\DosenController;
use App\Htpp\Controllers\PengajuanDospemController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/uji-coba', [UjiCobaController::class, 'index'])->name('uji-coba.index');

Route::get('/uji-a', fn () => 'halaman A');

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

Route::get('/dosen', [DosenController::class, 'index'])->name('dosen.index');
Route::get('/dosen/{dosen', [DosenController::class, 'show'])->name('dosen.show');

Route::get('/pengajuan/create', [PengajuanDospemController::class, 'create'])->name('pengajuan.create');
Route::post('/pengajuan', [PengajuanDospemController::class, 'store'])->name('pengajuan.store');
Route::get('/pengajuan/persetujuan', [PengajuanDospemController::class, 'persetujuan'])->name('pengajuan.persetujuan');
Route::patch('/pengajuan/{pengajuan}/status', [PengajuanDospemController::class, 'updateStatus'])->name(pengajuan.updateStatus);