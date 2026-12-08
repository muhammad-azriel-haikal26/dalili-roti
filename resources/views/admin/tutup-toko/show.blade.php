@extends('layouts.admin')

@section('judul', 'Detail Roti Sisa (Waste) Tutup Toko')

@section('konten')

    <!-- Header Halaman -->
    <div class="konten-header d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
        <div>
            <a href="{{ route('admin.tutup-toko.form') }}" class="text-decoration-none text-muted mb-2 d-inline-block">
                &larr; Kembali ke Tutup Toko
            </a>
            <h1>Detail Roti Sisa (Waste) Tutup Toko</h1>
            <div class="subjudul mb-0">
                Laporan pemeriksaan fisik roti etalase yang dibukukan sebagai waste saat penutupan toko
            </div>
        </div>

        <a href="{{ route('admin.tutup-toko.form') }}" class="btn-roti-outline" style="background: var(--surface);">
            Form Tutup Toko Hari Ini
        </a>
    </div>

    <!-- filter tanggal operasional -->
    <div class="kartu mb-4" style="background: #ffffff; border: 1px solid var(--border);">
        <form method="GET" action="{{ route('admin.tutup-toko.show') }}" class="row g-3 align-items-end">
            <div class="col-md-4 col-sm-6">
                <label for="tanggal" class="form-label fw-bold small text-muted">Pilih Tanggal Operasional:</label>
                <input
                    type="date"
                    id="tanggal"
                    name="tanggal"
                    class="form-control"
                    value="{{ $tanggal }}"
                    max="{{ today()->format('Y-m-d') }}"
                    required
                >
            </div>
            <div class="col-md-2 col-sm-6">
                <button type="submit" class="btn-roti w-100 shadow-sm" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px;">
                    <i class="bi bi-search"></i>
                    <span>Tampilkan</span>
                </button>
            </div>
            <div class="col-md-6 col-12">
                <label class="form-label fw-bold small text-muted d-block">Shortcut Tanggal Cepat:</label>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('admin.tutup-toko.show', ['tanggal' => today()->format('Y-m-d')]) }}" class="btn btn-sm {{ $tanggal === today()->format('Y-m-d') ? 'btn-dark' : 'btn-outline-secondary' }} rounded-pill px-3">
                        Hari Ini
                    </a>
                    <a href="{{ route('admin.tutup-toko.show', ['tanggal' => today()->subDay()->format('Y-m-d')]) }}" class="btn btn-sm {{ $tanggal === today()->subDay()->format('Y-m-d') ? 'btn-dark' : 'btn-outline-secondary' }} rounded-pill px-3">
                        Kemarin
                    </a>
                    <a href="{{ route('admin.tutup-toko.show', ['tanggal' => today()->subDays(2)->format('Y-m-d')]) }}" class="btn btn-sm {{ $tanggal === today()->subDays(2)->format('Y-m-d') ? 'btn-dark' : 'btn-outline-secondary' }} rounded-pill px-3">
                        2 Hari Lalu
                    </a>

                    @if ($riwayatTanggal->isNotEmpty())
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary rounded-pill px-3 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                Riwayat Tanggal Tersedia
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="max-height: 280px; overflow-y: auto;">
                                @foreach ($riwayatTanggal as $itemTgl)
                                    @php $tglStr = $itemTgl->tanggal_operasional->format('Y-m-d'); @endphp
                                    <li>
                                        <a class="dropdown-item d-flex justify-content-between align-items-center gap-3 {{ $tanggal === $tglStr ? 'active fw-bold' : '' }}" href="{{ route('admin.tutup-toko.show', ['tanggal' => $tglStr]) }}">
                                            <span>{{ $itemTgl->tanggal_operasional->translatedFormat('d M Y') }}</span>
                                            <span class="badge bg-secondary">{{ $itemTgl->total_waste }} roti</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- jik ada data tutup toko pada tanggal -->
    @if ($tutupToko)
        <!-- Kartu Audit Operasional & Ringkasan -->
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="kartu h-100" style="border-left: 4px solid var(--accent);">
                    <div class="text-muted small mb-1">Informasi Penutupan Toko</div>
                    <h3 class="mb-2" style="color: var(--accent-dark);">
                        {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}
                    </h3>
                    <div class="small text-muted mb-1">
                        Resmi ditutup pada: <strong>{{ $tutupToko->waktu->format('H:i') }} WIB</strong>
                    </div>
                    <div class="small text-muted">
                        Petugas Penutup: <strong>{{ $tutupToko->dilakukanOleh->nama ?? 'Admin' }}</strong>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="kartu h-100" style="border-left: 4px solid var(--danger);">
                    <div class="text-muted small">Total Roti Sisa (Waste)</div>
                    <div class="angka mt-2" style="font-size: 26px; font-weight: 700; color: var(--danger);">
                        {{ number_format($totalQtyWaste, 0, ',', '.') }}
                        <span style="font-size: 14px; font-weight: normal; color: var(--text-muted);">buah</span>
                    </div>
                    <div class="small text-muted mt-1">Dibuang dari rak etalase</div>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="kartu h-100" style="border-left: 4px solid #ea580c;">
                    <div class="text-muted small">Estimasi Nilai Kerugian</div>
                    <div class="angka mt-2" style="font-size: 20px; font-weight: 700; color: #ea580c;">
                        Rp {{ number_format($totalNominalWaste, 0, ',', '.') }}
                    </div>
                    <div class="small text-muted mt-1">Berdasarkan harga jual</div>
                </div>
            </div>
        </div>

        <!-- Tabel Rincian Roti Kebuang -->
        <div class="kartu">
            <div class="kartu-header d-flex justify-content-between align-items-center mb-3">
                <h3 class="mb-0">Rincian Roti yang Dibuang (Waste)</h3>
                <span class="badge bg-secondary fs-6">{{ $wasteItems->count() }} varian roti</span>
            </div>

            @if ($wasteItems->isNotEmpty())
                <div style="overflow-x: auto;">
                    <table class="tabel-admin">
                        <thead>
                            <tr>
                                <th style="width: 50px;" class="text-center">No</th>
                                <th>Nama Roti</th>
                                <th>Kategori</th>
                                <th style="text-align: right;">Harga Satuan</th>
                                <th style="text-align: center; width: 140px;">Jumlah Sisa (Qty)</th>
                                <th style="text-align: right; width: 180px;">Estimasi Nilai (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($wasteItems as $index => $item)
                                @php
                                    $qty = abs($item->qty);
                                    $harga = $item->produk->harga ?? 0;
                                    $subtotal = $qty * $harga;
                                @endphp
                                <tr>
                                    <td class="text-center text-muted">{{ $index + 1 }}</td>
                                    <td>
                                        <span style="font-weight: 600; font-size: 14px;">
                                            {{ $item->produk->nama ?? 'Produk Dihapus' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            {{ $item->produk->kategori->nama ?? 'Tanpa Kategori' }}
                                        </span>
                                    </td>
                                    <td style="text-align: right;" class="angka">
                                        Rp {{ number_format($harga, 0, ',', '.') }}
                                    </td>
                                    <td style="text-align: center;">
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle fs-6 px-3 py-1 fw-bold">
                                            {{ $qty }} buah
                                        </span>
                                    </td>
                                    <td style="text-align: right;" class="angka fw-bold text-danger">
                                        Rp {{ number_format($subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot style="background: var(--bg); border-top: 2px solid var(--border);">
                            <tr style="font-weight: 700; font-size: 15px;">
                                <td colspan="4" style="text-align: right;">TOTAL KESELURUHAN ROTI SISA:</td>
                                <td style="text-align: center; color: var(--danger);">
                                    {{ number_format($totalQtyWaste, 0, ',', '.') }} buah
                                </td>
                                <td style="text-align: right; color: var(--danger);" class="angka">
                                    Rp {{ number_format($totalNominalWaste, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @else
                <div class="alert alert-info py-3 mb-0">
                    Tidak ada catatan sisa roti (0 buah) yang dibuang saat tutup toko pada tanggal ini. Seluruh roti terjual habis!
                </div>
            @endif
        </div>

    <!-- jika tidak ada data tutup  -->
    @else
        <div class="kartu text-center py-5">
            <div class="mb-3">
                <i class="bi bi-calendar-x text-muted" style="font-size: 48px;"></i>
            </div>
            <h4 class="fw-bold mb-2">Tidak Ada Data Tutup Toko</h4>
            <p class="text-muted mb-4" style="max-width: 520px; margin: 0 auto;">
                Operasional toko belum atau tidak ditutup pada tanggal <strong>{{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}</strong>. Silakan pilih tanggal lain yang tersedia pada filter di atas.
            </p>
            <div class="d-flex justify-content-center gap-2">
                @if ($riwayatTanggal->isNotEmpty())
                    <a href="{{ route('admin.tutup-toko.show', ['tanggal' => $riwayatTanggal->first()->tanggal_operasional->format('Y-m-d')]) }}" class="btn-roti">
                        Lihat Data Terakhir ({{ $riwayatTanggal->first()->tanggal_operasional->translatedFormat('d M Y') }})
                    </a>
                @endif
                <a href="{{ route('admin.tutup-toko.form') }}" class="btn-roti-outline">
                    Kembali ke Form Tutup Toko
                </a>
            </div>
        </div>
    @endif

@endsection
