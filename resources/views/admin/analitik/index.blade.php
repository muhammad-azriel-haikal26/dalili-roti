@extends('layouts.admin')

@section('judul', 'Laporan Analitik Bisnis')

@section('konten')

    <!-- header -->    
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div class="konten-header mb-0">
            <h1>Laporan Analitik & Tren Penjualan</h1>
            <div class="subjudul">Ringkasan performa bisnis, tren pendapatan, dan perilaku pembeli untuk pengambilan keputusan.</div>
        </div>

        <!-- Toolbar Filter Interaktif -->
        <div class="d-flex align-items-center flex-wrap gap-2">
            <div class="btn-group" role="group">
                <a href="{{ route('admin.analitik.index', ['periode' => 'semua']) }}" 
                   class="btn-roti{{ $periode === 'semua' && !$tanggalMulaiInput ? '' : '-outline' }}" style="padding: 6px 12px; font-size: 12.5px;">
                    Semua
                </a>
                <a href="{{ route('admin.analitik.index', ['periode' => 'bulan_ini']) }}" 
                   class="btn-roti{{ $periode === 'bulan_ini' ? '' : '-outline' }}" style="padding: 6px 12px; font-size: 12.5px;">
                    Bulan Ini
                </a>
                <a href="{{ route('admin.analitik.index', ['periode' => 'bulan_lalu']) }}" 
                   class="btn-roti{{ $periode === 'bulan_lalu' ? '' : '-outline' }}" style="padding: 6px 12px; font-size: 12.5px;">
                    Bulan Lalu
                </a>
                <a href="{{ route('admin.analitik.index', ['periode' => '7_hari']) }}" 
                   class="btn-roti{{ $periode === '7_hari' ? '' : '-outline' }}" style="padding: 6px 12px; font-size: 12.5px;">
                    7 Hari
                </a>
            </div>

            <!-- Form Rentang Tanggal Kustom -->
            <form method="GET" action="{{ route('admin.analitik.index') }}" class="d-flex align-items-center gap-1 m-0">
                <input type="date" name="tanggal_mulai" value="{{ $tanggalMulaiInput }}" class="form-control" style="padding: 4px 8px; font-size: 12px;" required>
                <span style="font-size: 12px; color: var(--text-muted);">-</span>
                <input type="date" name="tanggal_selesai" value="{{ $tanggalSelesaiInput }}" class="form-control" style="padding: 4px 8px; font-size: 12px;" required>
                <button type="submit" class="btn-roti" style="padding: 5px 10px; font-size: 12px;">Filter</button>
            </form>
        </div>
    </div>

    <!-- Info Banner Periode Terpilih -->
    <div class="mb-4" style="background: #FAF5EE; border-left: 4px solid var(--accent); padding: 8px 14px; border-radius: 4px; font-size: 13px; color: var(--accent-dark);">
        Menampilkan data analitik periode: <strong>{{ $labelPeriode }}</strong>
    </div>

   
    <!-- 4 kpi cards -->
  
    <div class="grid-stat mb-4">
        <!-- Card 1: Total Omzet -->
        <div class="stat-box">
            <div class="stat-label">Total Omzet Penjualan</div>
            <div class="stat-angka angka" style="color: var(--accent); font-size: 26px;">
                Rp {{ number_format($totalOmset, 0, ',', '.') }}
            </div>
            <div class="stat-desc">
                Meja: Rp {{ number_format($totalOmsetOffline, 0, ',', '.') }} · Web: Rp {{ number_format($totalOmsetOnline, 0, ',', '.') }}
            </div>
        </div>

        <!-- Card 2: Total Transaksi -->
        <div class="stat-box">
            <div class="stat-label">Total Transaksi</div>
            <div class="stat-angka angka" style="font-size: 26px;">
                {{ $totalTransaksi }} <span style="font-size: 14px; font-weight: normal; color: var(--text-muted);">struk</span>
            </div>
            <div class="stat-desc">
                {{ $totalTxOffline }} kasir meja · {{ $totalTxOnline }} pesanan online
            </div>
        </div>

        <!-- Card 3: Average Order Value (AOV) -->
        <div class="stat-box">
            <div class="stat-label">Rata-rata Belanja (AOV)</div>
            <div class="stat-angka angka" style="color: #2b2320; font-size: 26px;">
                Rp {{ number_format($aov, 0, ',', '.') }}
            </div>
            <div class="stat-desc">Rata-rata nilai transaksi per struk</div>
        </div>

        <!-- Card 4: Total Roti Terjual -->
        <div class="stat-box">
            <div class="stat-label">Total Roti Terjual</div>
            <div class="stat-angka angka" style="color: var(--success); font-size: 26px;">
                {{ number_format($totalRotiTerjual, 0, ',', '.') }} <span style="font-size: 14px; font-weight: normal; color: var(--text-muted);">pcs</span>
            </div>
            <div class="stat-desc">Total volume roti dinikmati pelanggan</div>
        </div>
    </div>

    
    <!-- 3. Z-Pattern Diagonal  -->
    <div class="row g-4 mb-4">
        <!-- Grafik Tren Penjualan (Stacked Bar) -->
        <div class="col-lg-8">
            <div class="kartu h-100">
                <div class="kartu-header d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h3 class="mb-0">Tren Penjualan (Offline vs Online)</h3>
                        <div style="font-size: 12px; color: var(--text-muted);">Perbandingan volume omzet kasir meja dan website</div>
                    </div>
                    <span class="badge" style="background: #FAF5EE; color: var(--accent); border: 1px solid var(--border);"></span>
                </div>
                <div style="position: relative; height: 280px; width: 100%;">
                    <canvas id="chartTren"></canvas>
                </div>
            </div>
        </div>

        <!-- Donut Chart: Komposisi Metode Pembayaran -->
        <div class="col-lg-4">
            <div class="kartu h-100">
                <div class="kartu-header d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h3 class="mb-0">Metode Pembayaran</h3>
                        <div style="font-size: 12px; color: var(--text-muted);">Cash Laci vs QRIS Rekening</div>
                    </div>
                    <span class="badge" style="background: #FAF5EE; color: var(--accent); border: 1px solid var(--border);"></span>
                </div>
                <div style="position: relative; height: 210px; width: 100%;">
                    <canvas id="chartMetode"></canvas>
                </div>
                <div class="mt-3 pt-3 border-top" style="font-size: 12.5px;">
                    <div class="d-flex justify-content-between py-1">
                        <span><span style="display:inline-block; width:10px; height:10px; background:#5B7553; border-radius:50%; margin-right:6px;"></span>Tunai (Cash):</span>
                        <strong class="angka">Rp {{ number_format($cashTotal, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span><span style="display:inline-block; width:10px; height:10px; background:#B5652E; border-radius:50%; margin-right:6px;"></span>Digital (QRIS):</span>
                        <strong class="angka">Rp {{ number_format($qrisTotal, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <!-- 4. BARIS BAWAH: JAM RAMAI & LEADERBOARD PRODUK (Z-Pattern Bottom)         -->
    <div class="row g-4 mb-4">
        <!-- Pola Jam Ramai (Peak Sales Hours) -->
        <div class="col-lg-6">
            <div class="kartu h-100">
                <div class="kartu-header d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h3 class="mb-0">Pola Jam Ramai (Peak Hours)</h3>
                        <div style="font-size: 12px; color: var(--text-muted);">Frekuensi transaksi berdasarkan jam operasional (06:00 - 21:00)</div>
                    </div>
                    <span class="badge" style="background: #FAF5EE; color: var(--accent); border: 1px solid var(--border);"></span>
                </div>
                <div style="position: relative; height: 260px; width: 100%;">
                    <canvas id="chartJam"></canvas>
                </div>
                <div class="form-text mt-2" style="font-size: 11.5px;">
                    Wawasan: Puncak transaksi terjadi pada jam makan siang (12:00 - 13:00). Pastikan stok roti segar tersedia optimal sebelum jam sibuk.
                </div>
            </div>
        </div>

        <!-- Leaderboard Produk: Top 5 & Evaluasi Slow Mover -->
        <div class="col-lg-6">
            <div class="kartu h-100">
                <div class="kartu-header mb-3">
                    <h3 class="mb-0">Performa Produk Roti</h3>
                    <div style="font-size: 12px; color: var(--text-muted);">5 Varian terlaris (Star Products) & 5 varian paling lambat terjual</div>
                </div>

                <!-- 5 Produk Terlaris -->
                <div class="mb-3">
                    <div style="font-weight: 700; font-size: 13px; color: var(--accent); margin-bottom: 8px;">
                        ★ 5 Produk Terlaris (Top Sellers)
                    </div>
                    <div class="table-responsive">
                        <table class="tabel-admin" style="font-size: 12.5px;">
                            <thead>
                                <tr>
                                    <th>Nama Roti</th>
                                    <th style="text-align: right; width: 80px;">Terjual</th>
                                    <th style="text-align: right; width: 130px;">Kontribusi Omzet</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($topProduk as $idx => $tp)
                                    <tr>
                                        <td>
                                            <span style="font-weight: 600;">{{ $idx + 1 }}. {{ $tp['nama'] }}</span>
                                        </td>
                                        <td style="text-align: right;" class="angka">
                                            <strong>{{ $tp['qty'] }}</strong> pcs
                                        </td>
                                        <td style="text-align: right;" class="angka" style="color: var(--accent-dark);">
                                            Rp {{ number_format($tp['total'], 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-2">Belum ada penjualan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Produk Kurang Laku (Slow Mover) -->
                <div>
                    <div style="font-weight: 700; font-size: 13px; color: var(--text-muted); margin-bottom: 8px;">
                        ⚠️ Perhatian: Roti Paling Lambat Terjual (Slow Mover)
                    </div>
                    <div class="table-responsive">
                        <table class="tabel-admin" style="font-size: 12px; background: #FAF5EE;">
                            <thead>
                                <tr>
                                    <th>Nama Roti</th>
                                    <th style="text-align: right; width: 90px;">Terjual</th>
                                    <th style="text-align: right; width: 90px;">Sisa Rak</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($slowProduk as $sp)
                                    <tr>
                                        <td>{{ $sp['nama'] }}</td>
                                        <td style="text-align: right;" class="angka">{{ $sp['qty'] }} pcs</td>
                                        <td style="text-align: right;" class="angka" style="color: var(--accent-dark);">
                                            {{ $sp['stok_sisa'] }} pcs
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    
    <!-- 5. INISIALISASI CHART JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const formatRupiah = (val) => 'Rp ' + new Intl.NumberFormat('id-ID').format(val);

            // 1. Chart Tren Penjualan (Stacked Bar)
            const ctxTren = document.getElementById('chartTren').getContext('2d');
            new Chart(ctxTren, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($chartTrenLabels) !!},
                    datasets: [
                        {
                            label: 'Kasir Meja (Offline)',
                            data: {!! json_encode($chartTrenOffline) !!},
                            backgroundColor: '#B5652E',
                            borderRadius: 4,
                        },
                        {
                            label: 'Pemesanan Web (Online)',
                            data: {!! json_encode($chartTrenOnline) !!},
                            backgroundColor: '#D4A373',
                            borderRadius: 4,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            stacked: true,
                            grid: { display: false }
                        },
                        y: {
                            stacked: true,
                            ticks: {
                                callback: (v) => 'Rp ' + (v / 1000) + 'k'
                            }
                        }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: (ctx) => `${ctx.dataset.label}: ${formatRupiah(ctx.raw)}`
                            }
                        },
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // 2. Chart Metode Pembayaran (Donut)
            const ctxMetode = document.getElementById('chartMetode').getContext('2d');
            new Chart(ctxMetode, {
                type: 'doughnut',
                data: {
                    labels: ['Tunai (Cash)', 'Digital (QRIS)'],
                    datasets: [{
                        data: [{{ $cashTotal }}, {{ $qrisTotal }}],
                        backgroundColor: ['#5B7553', '#B5652E'],
                        borderWidth: 2,
                        borderColor: '#FFFFFF'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: (ctx) => `${ctx.label}: ${formatRupiah(ctx.raw)}`
                            }
                        },
                        legend: { display: false }
                    },
                    cutout: '70%'
                }
            });

            // 3. Chart Pola Jam Ramai (Vertical Bar)
            const ctxJam = document.getElementById('chartJam').getContext('2d');
            new Chart(ctxJam, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($jamLabels) !!},
                    datasets: [{
                        label: 'Frekuensi Transaksi',
                        data: {!! json_encode($jamData) !!},
                        backgroundColor: '#8F4E22',
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: { grid: { display: false } },
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 2 }
                        }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => `${ctx.raw} Transaksi`
                            }
                        }
                    }
                }
            });
        });
    </script>

@endsection
