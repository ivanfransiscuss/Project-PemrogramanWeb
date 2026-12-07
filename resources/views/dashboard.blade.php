@extends('layouts.app')

@section('title', 'Dashboard - PKM Center FIK UPNVJ')

@section('content')
    <div class="page-header">
        <div>
            <h1>Dashboard PKM Center</h1>
            <p class="page-subtitle">
                Selamat datang, <strong>{{ $user->name }}</strong>. Pantau ringkasan progres, jadwal tahapan PKM, dan informasi terbaru di sini.
            </p>
        </div>
        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            @if (Route::has('repositori.index'))
                <a href="{{ route('repositori.index') }}" class="btn btn-secondary">Repositori PKM</a>
            @endif
            @if (Route::has('logbook.index'))
                <a href="{{ route('logbook.index') }}" class="btn btn-primary">Logbook Bimbingan</a>
            @endif
        </div>
    </div>

    <div class="grid-4" style="margin-bottom: 20px;">
        <div class="card" style="margin-bottom: 0;">
            <span class="form-hint">Total Kelompok PKM</span>
            <h2 style="font-size: 28px; margin-top: 4px;">{{ $statistik['total_kelompok'] }}</h2>
            <span class="form-hint">{{ $statistik['total_mahasiswa'] }} mahasiswa terdaftar</span>
        </div>

        <div class="card" style="margin-bottom: 0;">
            <span class="form-hint">Dosen Pembimbing</span>
            <h2 style="font-size: 28px; margin-top: 4px;">{{ $statistik['total_dosen'] }}</h2>
            <span class="form-hint">Rata-rata kuota: {{ $statistik['rata_kuota_dosen'] }} kelompok</span>
        </div>

        <div class="card" style="margin-bottom: 0;">
            <span class="form-hint">Dokumen Repositori</span>
            <h2 style="font-size: 28px; margin-top: 4px;">{{ $statistik['total_repositori'] }}</h2>
            <span class="form-hint">
                Tahun: {{ $statistik['tahun_repo_awal'] ?? '-' }} s.d. {{ $statistik['tahun_repo_terbaru'] ?? '-' }}
            </span>
        </div>

        <div class="card" style="margin-bottom: 0;">
            <span class="form-hint">Catatan Logbook</span>
            <h2 style="font-size: 28px; margin-top: 4px;">{{ $statistik['total_logbook'] }}</h2>
            <span class="form-hint">{{ $statistik['logbook_disetujui'] }} pertemuan disetujui</span>
        </div>
    </div>

    {{-- Card Visualisasi Ringkasan Data & Status --}}
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Ringkasan Statistik &amp; Status Anda</h2>
            <span class="badge badge-hijau">{{ $user->role === 'dosen' ? 'Dosen Pembimbing' : 'Mahasiswa' }}</span>
        </div>

        <div class="grid-2" style="align-items: start;">
            {{-- SISI KIRI: Distribusi Kuota Bimbingan Dosen (Bar Chart) --}}
            <div style="padding-right: 12px;">
                <div style="margin-bottom: 10px;">
                    <p style="font-weight: 600; margin-bottom: 2px;">Distribusi Kapasitas Bimbingan Dosen</p>
                    <span class="form-hint">Sebaran jumlah dosen pembimbing berdasarkan kuota kelompok</span>
                </div>

                <div style="position: relative; height: 210px; width: 100%;">
                    <canvas id="chartKuotaDosen"></canvas>
                </div>

                <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; margin-top: 14px; padding-top: 12px; border-top: 1px solid var(--warna-border); text-align: center;">
                    <div>
                        <span class="form-hint" style="display: block;">Total Dosen</span>
                        <strong style="font-size: 15px; color: var(--teks-utama);">{{ $statistik['total_dosen'] }}</strong>
                    </div>
                    <div>
                        <span class="form-hint" style="display: block;">Rata-rata</span>
                        <strong style="font-size: 15px; color: var(--teks-utama);">{{ $statistik['rata_kuota_dosen'] }}</strong>
                    </div>
                    <div>
                        <span class="form-hint" style="display: block;">Terendah</span>
                        <strong style="font-size: 15px; color: var(--teks-utama);">{{ $statistik['min_kuota_dosen'] }}</strong>
                    </div>
                    <div>
                        <span class="form-hint" style="display: block;">Tertinggi</span>
                        <strong style="font-size: 15px; color: var(--teks-utama);">{{ $statistik['max_kuota_dosen'] }}</strong>
                    </div>
                </div>
            </div>

            {{-- SISI KANAN: Progres Kelompok (Mahasiswa) atau Sebaran Skema PKM --}}
            <div>
                @if ($user->role === 'dosen')
                    <div style="margin-bottom: 10px;">
                        <p style="font-weight: 600; margin-bottom: 2px;">Sebaran Skema PKM &amp; Aktivitas Bimbingan</p>
                        <span class="form-hint">Proporsi kelompok terdaftar berdasarkan bidang skema PKM</span>
                    </div>

                    <div style="display: flex; align-items: center; gap: 20px; flex-wrap: wrap;">
                        <div style="position: relative; height: 210px; width: 210px; flex-shrink: 0;">
                            <canvas id="chartSebaranSkema"></canvas>
                        </div>

                        <div style="flex: 1; min-width: 180px; display: flex; flex-direction: column; gap: 10px;">
                            <div style="padding: 10px 12px; border: 1px solid var(--warna-border); border-radius: 8px;">
                                <span class="form-hint" style="display: block;">Kelompok Dibimbing</span>
                                <strong style="font-size: 16px; color: var(--teks-utama);">{{ $ringkasanPeran['kelompok_bimbingan'] }} Kelompok</strong>
                            </div>
                            <div style="padding: 10px 12px; border: 1px solid var(--warna-border); border-radius: 8px;">
                                <span class="form-hint" style="display: block;">Pengajuan Menunggu</span>
                                <strong style="font-size: 16px; color: var(--teks-utama);">{{ $ringkasanPeran['pengajuan_menunggu'] }} Pengajuan</strong>
                            </div>
                            <div style="padding: 10px 12px; border: 1px solid var(--warna-border); border-radius: 8px;">
                                <span class="form-hint" style="display: block;">Logbook Perlu Review</span>
                                <strong style="font-size: 16px; color: var(--teks-utama);">{{ $ringkasanPeran['logbook_menunggu'] }} Catatan</strong>
                            </div>
                        </div>
                    </div>
                @else
                    @if ($ringkasanPeran['kelompok'])
                        <div style="margin-bottom: 10px;">
                            <p style="font-weight: 600; margin-bottom: 2px;">Progres Kelengkapan Proposal Anda</p>
                            <span class="form-hint">
                                {{ $ringkasanPeran['kelompok']->nama_kelompok }} &bull; Skema <strong>{{ $ringkasanPeran['kelompok']->skema_pkm }}</strong>
                            </span>
                        </div>

                        <div style="display: flex; align-items: center; gap: 20px; flex-wrap: wrap;">
                            <div style="position: relative; height: 210px; width: 210px; flex-shrink: 0;">
                                <canvas id="chartProgresKelompok"></canvas>
                                <div style="position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; pointer-events: none;">
                                    <strong style="font-size: 22px; color: var(--teks-utama); line-height: 1.1;">{{ $ringkasanPeran['persen_todo'] }}%</strong>
                                    <span class="form-hint" style="margin-top: 2px;">Selesai</span>
                                </div>
                            </div>

                            <div style="flex: 1; min-width: 180px; display: flex; flex-direction: column; gap: 10px;">
                                <div style="padding: 10px 12px; border: 1px solid var(--warna-border); border-radius: 8px;">
                                    <span class="form-hint" style="display: block;">Checklist Proposal</span>
                                    <strong style="font-size: 15px; color: var(--teks-utama);">
                                        {{ $ringkasanPeran['selesai_todo'] }} dari {{ $ringkasanPeran['total_todo'] }} tugas
                                    </strong>
                                </div>
                                <div style="padding: 10px 12px; border: 1px solid var(--warna-border); border-radius: 8px;">
                                    <span class="form-hint" style="display: block;">Riwayat Logbook</span>
                                    <strong style="font-size: 15px; color: var(--teks-utama);">
                                        {{ $ringkasanPeran['jumlah_logbook'] }} pertemuan
                                    </strong>
                                </div>
                                <div style="padding: 10px 12px; border: 1px solid var(--warna-border); border-radius: 8px;">
                                    <span class="form-hint" style="display: block;">Booking Bimbingan Aktif</span>
                                    <strong style="font-size: 15px; color: var(--teks-utama);">
                                        {{ $ringkasanPeran['booking_aktif'] }} jadwal
                                    </strong>
                                </div>
                            </div>
                        </div>
                    @else
                        <div style="margin-bottom: 10px;">
                            <p style="font-weight: 600; margin-bottom: 2px;">Sebaran Skema PKM Terdaftar</p>
                            <span class="form-hint">Anda belum tergabung dalam kelompok. Berikut sebaran skema saat ini:</span>
                        </div>

                        <div style="display: flex; align-items: center; gap: 20px; flex-wrap: wrap;">
                            <div style="position: relative; height: 195px; width: 195px; flex-shrink: 0;">
                                <canvas id="chartSebaranSkema"></canvas>
                            </div>
                            <div style="flex: 1; min-width: 180px;">
                                <p style="color: var(--teks-sekunder); font-size: 14px; margin-bottom: 12px;">
                                    Segera bentuk atau gabung kelompok untuk mulai memantau progres checklist proposal Anda.
                                </p>
                                @if (Route::has('kelompok.create'))
                                    <a href="{{ route('kelompok.create') }}" class="btn btn-primary btn-sm">Buat Kelompok Baru</a>
                                @endif
                            </div>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Timeline PKM 2026/2027</h2>
            </div>

            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Tahapan</th>
                            <th>Periode</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($timelinePkm as $item)
                            <tr>
                                <td>
                                    <strong style="color: var(--teks-utama);">{{ $item['tahap'] }}</strong>
                                    <div class="form-hint">{{ $item['keterangan'] }}</div>
                                </td>
                                <td style="white-space: nowrap;">{{ $item['periode'] }}</td>
                                <td>
                                    @if ($item['status'] === 'Berjalan')
                                        <span class="badge badge-hijau">{{ $item['status'] }}</span>
                                    @elseif ($item['status'] === 'Segera')
                                        <span class="badge badge-oranye">{{ $item['status'] }}</span>
                                    @else
                                        <span class="badge">{{ $item['status'] }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Berita &amp; Pengumuman PKM</h2>
            </div>

            <div style="display: flex; flex-direction: column; gap: 10px;">
                @foreach ($beritaPkm as $berita)
                    <a href="{{ $berita['url'] ?? '#' }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="berita-item-link">
                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 6px;">
                            <span class="badge badge-hijau">{{ $berita['kategori'] }}</span>
                            <span class="form-hint" style="margin-top: 0;">{{ $berita['tanggal'] }}</span>
                        </div>
                        <h3 class="berita-item-judul" style="font-size: 15px; margin-bottom: 4px; color: var(--teks-utama);">
                            {{ $berita['judul'] }}
                        </h3>
                        <p style="font-size: 14px; color: var(--teks-sekunder); margin-bottom: 8px;">
                            {{ $berita['ringkasan'] }}
                        </p>
                        <span class="berita-item-cta">Lihat postingan resmi &rarr;</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <style>
        .berita-item-link {
            display: block;
            text-decoration: none;
            color: inherit;
            padding: 12px;
            border: 1px solid var(--warna-border);
            border-radius: 8px;
            transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.15s ease;
        }
        .berita-item-link:hover {
            background-color: rgba(21, 128, 61, 0.04);
            border-color: #15803d;
            transform: translateY(-1px);
        }
        .berita-item-link:hover .berita-item-judul {
            color: #15803d !important;
        }
        .berita-item-cta {
            display: inline-block;
            font-size: 12.5px;
            font-weight: 600;
            color: #15803d;
        }
    </style>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Bar Chart: Distribusi Kuota Bimbingan Dosen
            const ctxKuota = document.getElementById('chartKuotaDosen');
            if (ctxKuota) {
                const labelKuota = @json($distribusiKuota->pluck('kuota_bimbingan')->map(fn($k) => 'Kuota ' . $k));
                const dataDosen = @json($distribusiKuota->pluck('jumlah_dosen'));

                new Chart(ctxKuota, {
                    type: 'bar',
                    data: {
                        labels: labelKuota.length ? labelKuota : ['Belum ada data'],
                        datasets: [{
                            label: 'Jumlah Dosen',
                            data: dataDosen.length ? dataDosen : [0],
                            backgroundColor: '#15803d',
                            hoverBackgroundColor: '#166534',
                            borderRadius: 6,
                            maxBarThickness: 44
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: (ctx) => ` ${ctx.parsed.y} dosen pembimbing`
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { stepSize: 1, precision: 0 },
                                grid: { color: 'rgba(0, 0, 0, 0.05)' }
                            },
                            x: {
                                grid: { display: false }
                            }
                        }
                    }
                });
            }

            // 2A. Donut Chart: Progres Checklist Proposal Mahasiswa
            const ctxProgres = document.getElementById('chartProgresKelompok');
            if (ctxProgres) {
                const selesai = {{ (int) ($ringkasanPeran['selesai_todo'] ?? 0) }};
                const total = {{ (int) ($ringkasanPeran['total_todo'] ?? 0) }};
                const belum = Math.max(total - selesai, 0);

                new Chart(ctxProgres, {
                    type: 'doughnut',
                    data: {
                        labels: ['Selesai', 'Belum Selesai'],
                        datasets: [{
                            data: total > 0 ? [selesai, belum] : [0, 1],
                            backgroundColor: ['#15803d', '#e5e7eb'],
                            borderWidth: 0,
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '72%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { boxWidth: 12, padding: 12, font: { size: 12 } }
                            },
                            tooltip: {
                                callbacks: {
                                    label: (ctx) => total > 0 ? ` ${ctx.label}: ${ctx.parsed} tugas` : ' Belum ada checklist'
                                }
                            }
                        }
                    }
                });
            }

            // 2B. Donut Chart: Sebaran Skema PKM (Dosen / Mahasiswa tanpa kelompok)
            const ctxSkema = document.getElementById('chartSebaranSkema');
            if (ctxSkema) {
                const labelSkema = @json($sebaranSkema->pluck('skema_pkm'));
                const dataSkema = @json($sebaranSkema->pluck('total'));

                new Chart(ctxSkema, {
                    type: 'doughnut',
                    data: {
                        labels: labelSkema.length ? labelSkema : ['Belum ada kelompok'],
                        datasets: [{
                            data: dataSkema.length ? dataSkema : [1],
                            backgroundColor: [
                                '#15803d',
                                '#0284c7',
                                '#d97706',
                                '#7c3aed',
                                '#db2777',
                                '#059669'
                            ],
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '62%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { boxWidth: 10, padding: 10, font: { size: 11 } }
                            },
                            tooltip: {
                                callbacks: {
                                    label: (ctx) => labelSkema.length ? ` ${ctx.label}: ${ctx.parsed} kelompok` : ' Belum ada data'
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endpush