# PKM Center FIK UPNVJ

Project Akhir Mata Kuliah Pemrograman Web — Kelompok 4 (S1 Sains Data, Fakultas Ilmu Komputer, UPN "Veteran" Jakarta).

Aplikasi web berbasis Laravel untuk memfasilitasi pembentukan tim PKM, to-do list persiapan proposal, direktori dan pengajuan dosen pembimbing, penjadwalan serta booking bimbingan, repositori template/contoh proposal, hingga catatan logbook bimbingan.

## Kebutuhan Sistem
- PHP 8.2 atau lebih baru
- Composer
- MySQL (XAMPP / Laragon)

## Cara Menjalankan dari Nol
1. Clone repository dan masuk ke folder project:
   ```bash
   git clone https://github.com/ivanfransiscuss/Project-PemrogramanWeb.git
   cd Project-PemrogramanWeb
   ```
2. Install dependency PHP:
   ```bash
   composer install
   ```
3. Salin file konfigurasi `.env`:
   - Windows: `copy .env.example .env`
   - macOS/Linux: `cp .env.example .env`
4. Buat database kosong bernama `project_web` di phpMyAdmin / MySQL, lalu sesuaikan `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=project_web
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. Generate application key:
   ```bash
   php artisan key:generate
   ```
6. Jalankan migration dan seeder:
   ```bash
   php artisan migrate:fresh --seed
   ```
7. Buat symlink storage untuk fitur unduh berkas repositori dan logbook:
   ```bash
   php artisan storage:link
   ```
8. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
   Lalu buka `http://127.0.0.1:8000` di browser.

9. Punya arkan
    1. Masuk ke Tinker:
    ```bash
    php artisan tinker
    ```
    ``` 
    2. Ambil user pertama:php
    ```bash
    $m = App\Models\User::first();
    ```
    3. Cek properti model (tabel, primary key, timestamps):php
    ```bash
    $m->getKeyName();
    $m->getTable();
    $m->usesTimestamps();
    ```
    4. Cek cast pada model Todo:php
    ```bash
    App\Models\Todo::first()->is_selesai;
    ```
    5. Cek relasi 2 arah:
    ```bash
    $m->profilMahasiswa;
    $m->profilMahasiswa->user;
    ```
    6. Keluar dari Tinker:
    ```bash
    exit
    ```
10. Punya tinna
    ```bash
    php artisan tinker
    ```
    ```bash
    DB::flushQueryLog(); DB::enableQueryLog(); foreach (App\Models\Kelompok::all() as $k) { $k->ketua->name; } count(DB::getQueryLog());
    ```
    ```bash
    DB::flushQueryLog(); DB::enableQueryLog(); foreach (App\Models\Kelompok::with('ketua')->get() as $k) { $k->ketua->name; } count(DB::getQueryLog());
    ```
    
## Akun Uji Coba (Seeder)
- **Mahasiswa:** `<nim>@mahasiswa.upnvj.ac.id` (contoh: `2510514014@mahasiswa.upnvj.ac.id`), password: `password123`
- **Dosen:** `<nama>@upnvj.ac.id` (contoh: `muhammad.panji.muslim@upnvj.ac.id`), password: `dosen123`

## Pembagian Tugas Kelompok

| Nama | NIM | Branch | Bagian yang Dikerjakan |
| :--- | :--- | :--- | :--- |
| Ivan Fransiscus | 2510514014 | `fitur/2510514014-auth-profil` | Setup proyek & repositori GitHub, migration & seeder user/profil, layout utama Blade/CSS/JS, autentikasi UPNVJ, edit profil, FAQ |
| Nindira Adiarty | 2510514006 | `fitur/2510514006-kelompok-todo` | Modul PKM Match, pembentukan kelompok (relasi many-to-many), dan To-Do List PKM |
| Christinna Bata | 2510514015 | `fitur/2510514015-dospem-pengajuan` | Modul direktori dosen pembimbing, pengajuan judul & dospem, serta halaman persetujuan dosen |
| Muhammad Arkan Ryanto | 2510514017 | `fitur/2510514017-jadwal-booking` | Modul jadwal bimbingan dosen dan booking jadwal bimbingan kelompok |
| Bramantyo Danadyaksa Wibawanto | 2510514008 | `fitur/2510514008-dashboard-logbook` | Modul dashboard ringkasan & grafik, repositori proposal, dan logbook bimbingan |
