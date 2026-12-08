@extends('layouts.admin')

@section('judul', 'Buku Kas')

@section('konten')

    <!-- Header & Aksi Cepat -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div class="konten-header mb-0">
            <h1>Buku Kas Toko</h1>
            <div class="subjudul">Pencatatan arus kas masuk, setoran kasir, dan biaya operasional.</div>
        </div>
        <div class="d-flex gap-2 align-items-center flex-wrap">
            <a href="{{ route('admin.kas.create') }}" class="btn-roti">
                 Catat Transaksi Kas
            </a>
            <a href="{{ route('admin.kas.harian') }}" class="btn-roti-outline">
                Lihat Kas Harian
            </a>
            <form method="GET" action="{{ route('admin.kas.index') }}" class="m-0">
                <input type="month" name="bulan" value="{{ $bulan }}" class="form-control" style="padding: 6px 10px; font-size: 13px;" onchange="this.form.submit()">
            </form>
        </div>
    </div>

    <!-- Alert Notifikasi -->
    @if (session('sukses'))
        <div class="kartu" style="padding: 12px 16px; border-left: 4px solid var(--success); margin-bottom: 20px;">
            <div style="color: var(--success); font-weight: 600;">
                {{ session('sukses') }}
            </div>
        </div>
    @endif

    @error('umum')
        <div class="kartu" style="padding: 12px 16px; border-left: 4px solid var(--danger); margin-bottom: 20px; background: var(--danger-bg);">
            <div style="color: var(--danger); font-weight: 600;">
                {{ $message }}
            </div>
        </div>
    @enderror

    <!-- Ringkasan Saldo Berjalan -->
    <div class="grid-stat mb-3">
        <div class="stat-box">
            <div class="stat-label">Total Saldo Kas</div>
            <div class="stat-angka angka" style="color: {{ $saldoTotal < 0 ? 'var(--danger)' : 'var(--accent)' }};">
                Rp {{ number_format($saldoTotal, 0, ',', '.') }}
            </div>
            <div class="stat-desc">
                {{ $isBulanSekarang ? 'Saldo berjalan per ' . $labelBulan : 'Saldo akhir per ' . $labelBulan }}
            </div>
        </div>

        <div class="stat-box">
            <div class="stat-label">Kas Tunai (Brankas)</div>
            <div class="stat-angka angka" style="color: {{ $saldo['tunai'] < 0 ? 'var(--danger)' : 'var(--text)' }};">
                Rp {{ number_format($saldo['tunai'], 0, ',', '.') }}
            </div>
            <div class="stat-desc">
                {{ $isBulanSekarang ? 'Fisik uang di toko saat ini' : 'Posisi kas tunai per ' . $labelBulan }}
            </div>
        </div>

        <div class="stat-box">
            <div class="stat-label">Rekening Bank (QRIS)</div>
            <div class="stat-angka angka" style="color: {{ $saldo['rekening'] < 0 ? 'var(--danger)' : 'var(--text)' }};">
                Rp {{ number_format($saldo['rekening'], 0, ',', '.') }}
            </div>
            <div class="stat-desc">
                {{ $isBulanSekarang ? 'Penerimaan digital & transfer' : 'Posisi rekening per ' . $labelBulan }}
            </div>
        </div>
    </div>

    <!-- Ringkasan Bulan Terpilih -->
    <div class="kartu p-3 mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div style="font-size: 13.5px; font-weight: 600;">
                Periode: {{ $labelBulan }}
            </div>
            <div class="d-flex gap-4">
                <div style="font-size: 13px;">
                    <span style="color: var(--text-muted);">Pemasukan Bulan Ini:</span>
                    <strong class="angka" style="color: var(--success); margin-left: 4px;">+ Rp {{ number_format($totalMasukBulanIni, 0, ',', '.') }}</strong>
                </div>
                <div style="font-size: 13px;">
                    <span style="color: var(--text-muted);">Pengeluaran Bulan Ini:</span>
                    <strong class="angka" style="color: var(--danger); margin-left: 4px;">− Rp {{ number_format($totalKeluarBulanIni, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Riwayat Transaksi -->
    <div class="kartu">
        <div class="kartu-header">
            <h3>Riwayat Transaksi Kas</h3>
            <div style="font-size: 12.5px; color: var(--text-muted);">
                Total {{ $riwayat->count() }} transaksi tercatat
            </div>
        </div>

        @if ($riwayat->isEmpty())
            <div style="color: var(--text-muted); padding: 16px 0; text-align: center;">
                Belum ada transaksi kas yang dicatat pada bulan ini.
            </div>
        @else
            <div style="overflow-x: auto;">
                <table class="tabel-admin">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Tipe</th>
                            <th>Sumber</th>
                            <th>Kategori</th>
                            <th>Keterangan</th>
                            <th>Jumlah</th>
                            <th>Dicatat Oleh</th>
                            <th style="text-align: right;">Bukti</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($riwayat as $r)
                            <tr>
                                <td style="white-space: nowrap;">
                                    {{ $r->tanggal->format('d M Y') }}
                                </td>
                                <td>
                                    @if ($r->tipe === 'masuk')
                                        <span class="status status-aman">Masuk</span>
                                    @else
                                        <span class="status status-habis">Keluar</span>
                                    @endif
                                </td>
                                <td>
                                    <span style="font-size: 12px; color: var(--text-muted);">
                                        {{ $r->sumber === 'tunai' ? 'Tunai' : 'Rekening' }}
                                    </span>
                                </td>
                                <td style="text-transform: capitalize; color: var(--text);">
                                    {{ str_replace('_', ' ', $r->kategori) }}
                                </td>
                                <td>
                                    <div style="font-weight: 500;">{{ $r->keterangan }}</div>
                                    @if ($r->nama_barang)
                                        <div style="font-size: 12px; color: var(--text-muted);">
                                            {{ $r->nama_barang }} ({{ $r->qty }} {{ $r->satuan }})
                                        </div>
                                    @endif
                                </td>
                                <td class="angka" style="white-space: nowrap; font-size: 14px; color: {{ $r->tipe === 'masuk' ? 'var(--success)' : 'var(--danger)' }};">
                                    {{ $r->tipe === 'masuk' ? '+' : '−' }} Rp {{ number_format($r->jumlah, 0, ',', '.') }}
                                </td>
                                <td style="color: var(--text-muted); font-size: 13px;">
                                    {{ $r->karyawan->nama }}
                                </td>
                                <td style="text-align: right;">
                                    @if ($r->bukti_url)
                                        <a href="{{ asset($r->bukti_url) }}" target="_blank" class="btn-roti-outline" style="padding: 3px 8px; font-size: 11px;">
                                            Lihat Foto
                                        </a>
                                    @else
                                        <span style="color: var(--text-muted); font-size: 12px;">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

@endsection