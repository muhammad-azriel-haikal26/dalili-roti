@extends('layouts.admin')

@section('judul', 'Laporan Harian')

@section('konten')

    <!-- Header & Filter Tanggal -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div class="konten-header mb-0">
            <h1>Laporan Penjualan & Shift</h1>
            <div class="subjudul">Rekapitulasi transaksi harian dan rekonsiliasi kas per shift kasir.</div>
        </div>

        <form method="GET" action="{{ route('admin.laporan.index') }}" class="d-flex align-items-center gap-2 m-0">
            <label for="tanggal" class="form-label mb-0" style="font-size: 13px; color: var(--text-muted); white-space: nowrap;">Tanggal:</label>
            <input type="date" id="tanggal" name="tanggal" value="{{ $tanggal }}" class="form-control" style="padding: 6px 10px; font-size: 13px;" onchange="this.form.submit()">
        </form>
    </div>

    <!-- Ringkasan Angka Penjualan -->
    <div class="grid-stat mb-4">
        <div class="stat-box">
            <div class="stat-label">Total Omset</div>
            <div class="stat-angka angka" style="color: var(--accent);">
                Rp {{ number_format($totalKeseluruhan, 0, ',', '.') }}
            </div>
            <div class="stat-desc">Cash + QRIS (Omzet produk roti)</div>
        </div>

        <div class="stat-box">
            <div class="stat-label">Pembayaran Cash</div>
            <div class="stat-angka angka">
                Rp {{ number_format($totalCash, 0, ',', '.') }}
            </div>
            <div class="stat-desc">Tunai laci kasir meja</div>
        </div>

        <div class="stat-box">
            <div class="stat-label">Pembayaran QRIS</div>
            <div class="stat-angka angka">
                Rp {{ number_format($totalQris, 0, ',', '.') }}
            </div>
            <div class="stat-desc">QRIS Kasir & Midtrans Web</div>
        </div>

        <div class="stat-box">
            <div class="stat-label">Jumlah Transaksi</div>
            <div class="stat-angka angka">
                {{ $jumlahTransaksi }}
            </div>
            <div class="stat-desc">Total pesanan & struk selesai</div>
        </div>
    </div>

    <!-- Kartu 1: Rekap per Shift Kasir -->
    <div class="kartu mb-4">
        <div class="kartu-header">
            <h3>Shift Kasir</h3>
            <div style="font-size: 12.5px; color: var(--text-muted);">
                Tanggal {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
            </div>
        </div>

        @if ($shifts->isEmpty())
            <div style="color: var(--text-muted); padding: 16px 0; text-align: center;">
                Tidak ada riwayat shift kasir pada tanggal ini.
            </div>
        @else
            <div style="overflow-x: auto;">
                <table class="tabel-admin">
                    <thead>
                        <tr>
                            <th>Kasir</th>
                            <th>Jam Kerja</th>
                            <th>Modal Awal</th>
                            <th>Kas Akhir Fisik</th>
                            <th>Selisih Kas</th>
                            <th>Status</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($shifts as $s)
                            <tr>
                                <td style="font-weight: 600;">
                                    {{ $s->karyawan->nama }}
                                </td>
                                <td style="color: var(--text-muted); font-size: 13px;">
                                    {{ $s->jam_mulai->format('H:i') }}
                                    @if ($s->jam_selesai) – {{ $s->jam_selesai->format('H:i') }} @endif
                                </td>
                                <td class="angka">
                                    Rp {{ number_format($s->modal_awal, 0, ',', '.') }}
                                </td>
                                <td class="angka">
                                    {{ $s->kas_akhir_fisik !== null ? 'Rp ' . number_format($s->kas_akhir_fisik, 0, ',', '.') : '—' }}
                                </td>
                                <td>
                                    @if ($s->selisih_kas !== null)
                                        <span class="angka" style="font-weight: 600; color: {{ $s->selisih_kas < 0 ? 'var(--danger)' : ($s->selisih_kas > 0 ? 'var(--success)' : 'var(--text)') }};">
                                            {{ $s->selisih_kas > 0 ? '+' : '' }}Rp {{ number_format($s->selisih_kas, 0, ',', '.') }}
                                        </span>
                                    @else
                                        <span style="color: var(--text-muted);">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($s->status === 'selesai')
                                        <span class="status status-aman">Selesai</span>
                                    @else
                                        <span class="status status-menipis">Berlangsung</span>
                                    @endif
                                </td>
                                <td style="text-align: right;">
                                    <a href="{{ route('admin.laporan.show', $s->id) }}" class="btn-roti-outline" style="padding: 4px 10px; font-size: 12px;">
                                        Detail Shift
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Kartu 2: Penjualan per Produk -->
    <div class="kartu">
        <div class="kartu-header">
            <h3>Rincian Produk Terjual</h3>
            <div style="font-size: 12.5px; color: var(--text-muted);">
                Total volume penjualan hari ini
            </div>
        </div>

        @if ($penjualanPerProduk->isEmpty())
            <div style="color: var(--text-muted); padding: 16px 0; text-align: center;">
                Belum ada produk yang terjual pada tanggal ini.
            </div>
        @else
            <div style="overflow-x: auto;">
                <table class="tabel-admin">
                    <thead>
                        <tr>
                            <th>Nama Roti</th>
                            <th style="width: 140px;">Jumlah Terjual</th>
                            <th style="text-align: right; width: 180px;">Total Penjualan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($penjualanPerProduk as $nama => $data)
                            <tr>
                                <td style="font-weight: 600;">
                                    {{ $nama }}
                                </td>
                                <td>
                                    <span class="angka">{{ $data['qty'] }}</span> <span style="font-size: 12px; color: var(--text-muted);">buah</span>
                                </td>
                                <td class="angka" style="text-align: right;">
                                    Rp {{ number_format($data['total'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

@endsection