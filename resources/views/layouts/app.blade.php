<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PKM Center FIK UPNVJ')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&family=Merriweather:wght@700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    @php
        $pengguna = auth()->user();
        $logoFile = file_exists(public_path('images/logo-upnvj.png'))
            ? 'images/logo-upnvj.png'
            : 'image/logo-upnvj.png';
        $ruteBeranda = Route::has('dashboard') ? route('dashboard') : url('/');
    @endphp

    <div class="{{ $pengguna ? 'app-layout' : '' }}">
        @if ($pengguna)
            <aside id="app-sidebar" class="sidebar" aria-label="Navigasi Utama">
                <div class="sidebar-header">
                    <a href="{{ $ruteBeranda }}" class="brand-link">
                        <img src="{{ asset($logoFile) }}" alt="Logo UPNVJ" class="brand-logo" width="38" height="38">
                        <div class="brand-text">
                            <span class="brand-title">PKM Center</span>
                            <span class="brand-subtitle">FIK UPNVJ</span>
                        </div>
                    </a>
                </div>

                <nav class="sidebar-nav">
                    <div class="nav-section-label">
                        {{ $pengguna->role === 'dosen' ? 'Menu Dosen' : 'Menu Mahasiswa' }}
                    </div>

                    <ul class="nav-list">
                        @if ($pengguna->role === 'dosen')
                            <li>
                                <a href="{{ Route::has('dashboard') ? route('dashboard') : '#' }}"
                                   class="nav-link {{ request()->routeIs('dashboard') ? 'aktif' : '' }}">
                                    <svg class="nav-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="3" width="7" height="7"></rect>
                                        <rect x="14" y="3" width="7" height="7"></rect>
                                        <rect x="14" y="14" width="7" height="7"></rect>
                                        <rect x="3" y="14" width="7" height="7"></rect>
                                    </svg>
                                    <span>Dashboard</span>
                                </a>
                            </li>
                            <li>
                                @php
                                    $rutePengajuanMasuk = Route::has('pengajuan.persetujuan')
                                        ? route('pengajuan.persetujuan')
                                        : (Route::has('pengajuan.index') ? route('pengajuan.index') : '#');
                                @endphp
                                <a href="{{ $rutePengajuanMasuk }}"
                                   class="nav-link {{ request()->routeIs('pengajuan.*') ? 'aktif' : '' }}">
                                    <svg class="nav-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <polyline points="14 2 14 8 20 8"></polyline>
                                    </svg>
                                    <span>Pengajuan Dospem Masuk</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ Route::has('jadwal.index') ? route('jadwal.index') : '#' }}"
                                   class="nav-link {{ request()->routeIs('jadwal.*') ? 'aktif' : '' }}">
                                    <svg class="nav-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                    </svg>
                                    <span>Jadwal Bimbingan</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ Route::has('booking.index') ? route('booking.index') : '#' }}"
                                   class="nav-link {{ request()->routeIs('booking.*') ? 'aktif' : '' }}">
                                    <svg class="nav-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <polyline points="14 2 14 8 20 8"></polyline>
                                        <line x1="16" y1="13" x2="8" y2="13"></line>
                                        <line x1="16" y1="17" x2="8" y2="17"></line>
                                        <polyline points="10 9 9 9 8 9"></polyline>
                                    </svg>
                                    <span>Persetujuan Booking</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ Route::has('logbook.index') ? route('logbook.index') : '#' }}"
                                   class="nav-link {{ request()->routeIs('logbook.*') ? 'aktif' : '' }}">
                                    <svg class="nav-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                                    </svg>
                                    <span>Logbook Bimbingan</span>
                                </a>
                            </li>
                        @else
                            <li>
                                <a href="{{ Route::has('dashboard') ? route('dashboard') : '#' }}"
                                   class="nav-link {{ request()->routeIs('dashboard') ? 'aktif' : '' }}">
                                    <svg class="nav-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="3" width="7" height="7"></rect>
                                        <rect x="14" y="3" width="7" height="7"></rect>
                                        <rect x="14" y="14" width="7" height="7"></rect>
                                        <rect x="3" y="14" width="7" height="7"></rect>
                                    </svg>
                                    <span>Dashboard</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ Route::has('kelompok.index') ? route('kelompok.index') : '#' }}"
                                   class="nav-link {{ request()->routeIs('kelompok.*', 'todo.*') ? 'aktif' : '' }}">
                                    <svg class="nav-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                    </svg>
                                    <span>Kelompok &amp; To-Do</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ Route::has('dosen.index') ? route('dosen.index') : '#' }}"
                                   class="nav-link {{ request()->routeIs('dosen.*', 'pengajuan.*') ? 'aktif' : '' }}">
                                    <svg class="nav-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <polyline points="14 2 14 8 20 8"></polyline>
                                    </svg>
                                    <span>Direktori Dosen &amp; Pengajuan</span>
                                </a>
                            </li>
                            <li>
                                @php
                                    $ruteBimbinganMhs = Route::has('booking.index')
                                        ? route('booking.index')
                                        : (Route::has('jadwal.index') ? route('jadwal.index') : '#');
                                @endphp
                                <a href="{{ $ruteBimbinganMhs }}"
                                   class="nav-link {{ request()->routeIs('jadwal.*', 'booking.*') ? 'aktif' : '' }}">
                                    <svg class="nav-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                    </svg>
                                    <span>Jadwal &amp; Booking Bimbingan</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ Route::has('repositori.index') ? route('repositori.index') : '#' }}"
                                   class="nav-link {{ request()->routeIs('repositori.*', 'logbook.*') ? 'aktif' : '' }}">
                                    <svg class="nav-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                                    </svg>
                                    <span>Repositori &amp; Logbook</span>
                                </a>
                            </li>
                        @endif

                        <li>
                            <a href="{{ Route::has('profil.edit') ? route('profil.edit') : '#' }}"
                               class="nav-link {{ request()->routeIs('profil.*') ? 'aktif' : '' }}">
                                <svg class="nav-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                <span>Edit Profil</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ Route::has('faq') ? route('faq') : '#' }}"
                               class="nav-link {{ request()->routeIs('faq') ? 'aktif' : '' }}">
                                <svg class="nav-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                                </svg>
                                <span>FAQ</span>
                            </a>
                        </li>
                    </ul>
                </nav>

                <div class="sidebar-footer">
                    <div class="user-card">
                        <div class="user-card-name">{{ $pengguna->name }}</div>
                        <div class="user-card-meta">
                            @if ($pengguna->role === 'dosen')
                                Dosen Pembimbing
                                @if ($pengguna->profilDosen)
                                    &middot; {{ $pengguna->profilDosen->nidn }}
                                @endif
                            @else
                                Mahasiswa
                                @if ($pengguna->profilMahasiswa)
                                    &middot; {{ $pengguna->profilMahasiswa->nim }}
                                @endif
                            @endif
                        </div>
                    </div>

                    <div class="sidebar-footer-actions">
                        <a href="{{ Route::has('profil.edit') ? route('profil.edit') : '#' }}"
                           class="btn btn-secondary btn-sm">
                            Profil
                        </a>

                        @if (Route::has('logout'))
                            <form action="{{ route('logout') }}" method="POST"
                                  data-konfirmasi="Apakah Anda yakin ingin keluar dari aplikasi?">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm">Keluar</button>
                            </form>
                        @else
                            <form action="#" method="POST">
                                @csrf
                                <button type="button" class="btn btn-danger btn-sm" disabled>Keluar</button>
                            </form>
                        @endif
                    </div>
                </div>
            </aside>

            <div id="sidebar-overlay" class="sidebar-overlay"></div>
        @endif

        <div class="main-content {{ $pengguna ? '' : 'tanpa-sidebar' }}">
            @if ($pengguna)
                <header class="mobile-topbar">
                    <div class="mobile-brand">
                        <a href="{{ $ruteBeranda }}" class="brand-link">
                            <img src="{{ asset($logoFile) }}" alt="Logo UPNVJ" class="brand-logo" width="38" height="38">
                            <div class="brand-text">
                                <span class="brand-title">PKM Center</span>
                                <span class="brand-subtitle">FIK UPNVJ</span>
                            </div>
                        </a>
                    </div>

                    <button type="button" id="btn-toggle-sidebar" class="btn-hamburger"
                            aria-controls="app-sidebar" aria-expanded="false">
                        Menu
                    </button>
                </header>
            @else
                <header class="guest-navbar">
                    <div class="guest-navbar-inner">
                        <div class="mobile-brand">
                            <a href="{{ $ruteBeranda }}" class="brand-link">
                                <img src="{{ asset($logoFile) }}" alt="Logo UPNVJ" class="brand-logo" width="38" height="38">
                                <div class="brand-text">
                                    <span class="brand-title">PKM Center</span>
                                    <span class="brand-subtitle">FIK UPNVJ</span>
                                </div>
                            </a>
                        </div>

                        <nav class="guest-nav-links" aria-label="Navigasi Pengunjung">
                            <a href="{{ Route::has('faq') ? route('faq') : '#' }}" class="btn btn-secondary btn-sm">FAQ</a>
                            @if (Route::has('login'))
                                <a href="{{ route('login') }}" class="btn btn-secondary btn-sm">Masuk</a>
                            @endif
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
                            @endif
                        </nav>
                    </div>
                </header>
            @endif

            <main class="content-container">
                @if (session('sukses') || session('success'))
                    <div class="alert alert-sukses" role="alert">
                        <span>{{ session('sukses') ?? session('success') }}</span>
                        <button type="button" class="alert-close" aria-label="Tutup notifikasi">&times;</button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-error" role="alert">
                        <span>{{ session('error') }}</span>
                        <button type="button" class="alert-close" aria-label="Tutup notifikasi">&times;</button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
