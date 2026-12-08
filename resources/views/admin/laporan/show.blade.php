@extends('layouts.admin')

@section('judul', 'Detail Shift')

@section('konten')

    <!-- Header & Aksi PDF -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('admin.laporan.index', ['tanggal' => $shift->tanggal_operasional->format('Y-m-d')]) }}" class="btn-roti-outline" style="padding: 6px 12px; font-size: 13px;">
                Kembali
            </a>
            <div class="konten-header mb-0">
                <h1 style="font-size: 19px; margin: 0;">Detail Shift — {{ $shift->karyawan->nama }}</h1>
                <div class="subjudul" style="font-size: 13px;">
                    {{ $shift->jam_mulai->format('H:i') }} @if ($shift->jam_selesai) – {{ $shift->jam_selesai->format('H:i') }} @endif
                    &middot; {{ $shift->tanggal_operasional->translatedFormat('d F Y') }}
                </div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            @if ($shift->status === 'selesai')
                <span class="status status-aman">Shift Selesai</span>
            @else
                <span class="status status-menipis">Shift Berlangsung</span>
            @endif
            <a href="{{ route('admin.laporan.pdf', $shift->id) }}" class="btn-roti" style="padding: 6px 14px; font-size: 13px;">
                Unduh PDF
            </a>
        </div>
    </div>

    <!-- Baris 1: Keuangan & Ringkasan Penjualan -->
    <div class="row g-4 mb-4">
        <!-- Rekap Kas -->
        <div class="col-md-6">
            <div class="kartu h-100">
                <div class="kartu-header">
                    <h3>Rekonsiliasi Kas Laci</h3>
                </div>

                <div class="d-flex justify-content-between py-2" style="border-bottom: 1px solid var(--border);">
                    <span style="color: var(--text-muted);">Modal Awal</span>
                    <span class="angka">Rp {{ number_format($shift->modal_awal, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between py-2" style="border-bottom: 1px solid var(--border);">
                    <div>
                        <div style="color: var(--text-muted);">Penjualan Tunai (Cash)</div>
                        @if ($totalCashOnline > 0)
                            <div style="font-size: 11px; color: var(--text-muted);">
                                Meja: Rp {{ number_format($totalCashOffline, 0, ',', '.') }} · Online: Rp {{ number_format($totalCashOnline, 0, ',', '.') }}
                            </div>
                        @endif
                    </div>
                    <span class="angka">Rp {{ number_format($totalCash, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between py-2" style="border-bottom: 1px solid var(--border);">
                    <div>
                        <div style="color: var(--text-muted);">Penjualan QRIS</div>
                        @if ($totalQrisOnline > 0)
                            <div style="font-size: 11px; color: var(--text-muted);">
                                Meja: Rp {{ number_format($totalQrisOffline, 0, ',', '.') }} · Online: Rp {{ number_format($totalQrisOnline, 0, ',', '.') }}
                            </div>
                        @endif
                    </div>
                    <span class="angka">Rp {{ number_format($totalQris, 0, ',', '.') }}</span>
                </div>

                @if ($shift->status === 'selesai')
                    <div class="d-flex justify-content-between py-2" style="border-bottom: 1px solid var(--border);">
                        <span style="color: var(--text-muted);">Total Kas Seharusnya di Laci</span>
                        <span class="angka">Rp {{ number_format($shift->kas_akhir_sistem, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2" style="border-bottom: 1px solid var(--border);">
                        <span style="color: var(--text-muted);">Fisik Dihitung Kasir</span>
                        <span class="angka">Rp {{ number_format($shift->kas_akhir_fisik, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between pt-3">
                        <strong style="font-size: 15px;">Selisih Kas</strong>
                        <strong class="angka" style="font-size: 16px; color: {{ $shift->selisih_kas < 0 ? 'var(--danger)' : ($shift->selisih_kas > 0 ? 'var(--success)' : 'var(--text)') }};">
                            {{ $shift->selisih_kas > 0 ? '+' : '' }}Rp {{ number_format($shift->selisih_kas, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="pt-3 mt-3" style="border-top: 1px solid var(--border);">
                        @if ($shift->kas_disetor)
                            <div style="color: var(--success); font-weight: 600; font-size: 13px;">
                                ✓ Setoran shift ini sudah dicatat di Buku Kas
                            </div>
                        @else
                            <a href="{{ route('admin.kas.create', ['shift_id' => $shift->id]) }}" class="btn-roti" style="font-size: 13px;">
                                Catat sebagai Setoran Kas
                            </a>
                        @endif
                    </div>
                @else
                    <div class="d-flex justify-content-between py-2" style="border-bottom: 1px solid var(--border);">
                        <span style="color: var(--text-muted);">Estimasi Kas di Laci Saat Ini</span>
                        <span class="angka">Rp {{ number_format($shift->modal_awal + $totalCash, 0, ',', '.') }}</span>
                    </div>
                    <div class="p-2 mt-2" style="color: var(--text-muted); font-size: 13px; font-style: italic;">
                        Shift masih berlangsung. Rekonsiliasi fisik & selisih kas akan dicatat setelah kasir menutup shift.
                    </div>
                @endif
            </div>
        </div>

        <!-- Ringkasan Penjualan -->
        <div class="col-md-6">
            <div class="kartu h-100">
                <div class="kartu-header">
                    <h3>Produk Terjual di Shift Ini</h3>
                </div>

                <div class="d-flex justify-content-between py-2 mb-2" style="border-bottom: 1px solid var(--border); font-size: 13px;">
                    <span>Total Transaksi: <strong>{{ $jumlahTransaksi }}</strong> @if($jumlahTransaksiOnline > 0)<small style="color: var(--text-muted);">({{ $jumlahTransaksiOffline }} meja · {{ $jumlahTransaksiOnline }} online)</small>@endif</span>
                    <span>Total Omset Roti: <strong class="angka" style="color: var(--accent);">Rp {{ number_format($totalKeseluruhan, 0, ',', '.') }}</strong></span>
                </div>
                @if ($jumlahTransaksiOnline > 0)
                    <div style="font-size: 11.5px; color: var(--text-muted); margin-bottom: 10px;">
                        * Penjualan online dihitung dari subtotal roti (ongkir kurir flat Rp 7.000 menjadi hak kurir, tidak masuk omzet toko).
                    </div>
                @endif

                @if ($penjualanPerProduk->isEmpty())
                    <div style="color: var(--text-muted); padding: 16px 0; text-align: center; font-size: 13px;">
                        Belum ada roti yang terjual pada shift ini.
                    </div>
                @else
                    <div style="max-height: 220px; overflow-y: auto;">
                        <table class="tabel-admin" style="font-size: 13px;">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Qty</th>
                                    <th style="text-align: right;">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($penjualanPerProduk as $nama => $data)
                                    <tr>
                                        <td>{{ $nama }}</td>
                                        <td class="angka">{{ $data['qty'] }}</td>
                                        <td class="angka" style="text-align: right;">Rp {{ number_format($data['total'], 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Baris 2: Pergerakan Stok Ledger Selama Shift -->
    <div class="kartu mb-4">
        <div class="kartu-header">
            <h3>Pergerakan Stok Roti Selama Shift</h3>
        </div>

        @if (empty($laporanStok))
            <div style="color: var(--text-muted); padding: 12px 0;">
                Tidak ada mutasi pergerakan stok selama shift ini.
            </div>
        @else
            <div style="overflow-x: auto;">
                <table class="tabel-admin">
                    <thead>
                        <tr>
                            <th>Nama Roti</th>
                            <th>Stok Awal</th>
                            <th>Restock Masuk</th>
                            <th>Terjual</th>
                            <th>Rusak</th>
                            <th>Stok Akhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($laporanStok as $row)
                            <tr>
                                <td style="font-weight: 600;">{{ $row['nama'] }}</td>
                                <td class="angka">{{ $row['stok_awal'] }}</td>
                                <td class="angka" style="color: {{ $row['restock'] > 0 ? 'var(--success)' : 'inherit' }};">
                                    {{ $row['restock'] > 0 ? '+' . $row['restock'] : '—' }}
                                </td>
                                <td class="angka">{{ $row['terjual'] > 0 ? $row['terjual'] : '—' }}</td>
                                <td class="angka" style="color: {{ $row['rusak'] > 0 ? 'var(--danger)' : 'inherit' }};">
                                    {{ $row['rusak'] > 0 ? $row['rusak'] : '—' }}
                                </td>
                                <td class="angka" style="font-weight: 700; color: var(--accent);">
                                    {{ $row['stok_akhir'] }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="form-text mt-2">
                Stok Akhir = Stok Awal + Restock Masuk − Terjual − Rusak (termasuk penyesuaian opname).
            </div>
        @endif
    </div>

    <!-- Baris 3: Hasil Stock Opname Fisik (Jika Sudah Tutup Shift) -->
    @if ($opname)
        <div class="kartu">
            <div class="kartu-header">
                <h3>Hasil Stock Opname Fisik</h3>
                <div style="font-size: 12.5px; color: var(--text-muted);">
                    Dicatat saat tutup shift: {{ $opname->waktu->format('d M Y, H:i') }}
                </div>
            </div>

            <div style="overflow-x: auto;">
                <table class="tabel-admin">
                    <thead>
                        <tr>
                            <th>Nama Roti</th>
                            <th>Hitungan Sistem</th>
                            <th>Fisik Nyata</th>
                            <th>Selisih</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($opname->detail as $d)
                            <tr>
                                <td style="font-weight: 600;">{{ $d->produk->nama ?? '-' }}</td>
                                <td class="angka">{{ $d->stok_sistem }}</td>
                                <td class="angka">{{ $d->stok_fisik }}</td>
                                <td>
                                    <span class="angka" style="font-weight: 600; color: {{ $d->selisih < 0 ? 'var(--danger)' : ($d->selisih > 0 ? 'var(--success)' : 'var(--text)') }};">
                                        {{ $d->selisih > 0 ? '+' : '' }}{{ $d->selisih }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

@endsection