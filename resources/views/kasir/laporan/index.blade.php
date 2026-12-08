@extends('layouts.kasir')

@section('judul', 'Laporan Shift')

@section('konten')
<div class="konten-kasir">

    {{-- Header laporan --}}
    <div class="mb-4">
        <h1>Laporan Shift</h1>
        <div class="subjudul">
            {{ Auth::user()->nama }}
            ·
            {{ $shift->tanggal_operasional->format('d M Y') }}
            ·
            {{ $shift->jam_mulai->format('H:i') }}
            @if ($shift->jam_selesai)
                – {{ $shift->jam_selesai->format('H:i') }}
            @endif
        </div>
    </div>

    {{-- Ringkasan Kas --}}
    <div class="kartu mb-4">
        <div class="mb-3">
            <h3 class="mb-1">Kas</h3>
            <div class="subjudul mb-0">
                Ringkasan uang tunai selama shift.
            </div>
        </div>

        <div class="baris-item">
            <div>
                <div class="nama-item">Modal awal</div>
            </div>
            <div class="angka">
                Rp {{ number_format($shift->modal_awal, 0, ',', '.') }}
            </div>
        </div>

        <div class="baris-item">
            <div>
                <div class="nama-item">Penjualan cash</div>
                @if ($totalCashOnline > 0)
                    <div class="sub-item" style="font-size: 11.5px; color: var(--text-muted);">
                        Meja: Rp {{ number_format($totalCashOffline, 0, ',', '.') }} · Online: Rp {{ number_format($totalCashOnline, 0, ',', '.') }}
                    </div>
                @endif
            </div>
            <div class="angka">
                Rp {{ number_format($totalCash, 0, ',', '.') }}
            </div>
        </div>

        <div class="baris-item">
            <div>
                <div class="nama-item">Penjualan QRIS</div>
                @if ($totalQrisOnline > 0)
                    <div class="sub-item" style="font-size: 11.5px; color: var(--text-muted);">
                        Meja: Rp {{ number_format($totalQrisOffline, 0, ',', '.') }} · Online: Rp {{ number_format($totalQrisOnline, 0, ',', '.') }}
                    </div>
                @endif
            </div>
            <div class="angka">
                Rp {{ number_format($totalQris, 0, ',', '.') }}
            </div>
        </div>

        <div style="border-top: 1px dashed var(--border); margin-top: 8px; padding-top: 16px;">
            <div class="d-flex justify-content-between align-items-center">
                <span style="font-weight: 600;">Seharusnya di laci</span>
                <span class="angka" style="font-size: 20px;">
                    Rp {{ number_format($kasSeharusnya, 0, ',', '.') }}
                </span>
            </div>

            <div class="subjudul mt-2">
                Modal awal + penjualan cash kasir. Penjualan QRIS (meja & online) langsung masuk ke rekening/Midtrans dan tidak masuk ke laci fisik.
            </div>
        </div>
    </div>

    {{-- Ringkasan Penjualan --}}
    <div class="kartu mb-4">
        <div class="mb-3">
            <h3 class="mb-1">Ringkasan Penjualan</h3>
            <div class="subjudul mb-0">
                Rekap transaksi selama shift.
            </div>
        </div>

        <div class="baris-item">
            <div>
                <div class="nama-item">Jumlah transaksi</div>
                @if ($jumlahTransaksiOnline > 0)
                    <div class="sub-item" style="font-size: 11.5px; color: var(--text-muted);">
                        {{ $jumlahTransaksiOffline }} kasir meja · {{ $jumlahTransaksiOnline }} online
                    </div>
                @endif
            </div>
            <div class="angka">
                {{ $jumlahTransaksi }}
            </div>
        </div>

        <div class="baris-item">
            <div>
                <div class="nama-item">Total pendapatan</div>
                <div class="sub-item">Cash + QRIS</div>
            </div>
            <div class="angka">
                Rp {{ number_format($totalKeseluruhan, 0, ',', '.') }}
            </div>
        </div>
    </div>

    {{-- Penjualan per Produk --}}
    <div class="kartu">
        <div class="mb-3">
            <h3 class="mb-1">Penjualan per Produk</h3>
            <div class="subjudul mb-0">
                Jumlah produk yang terjual selama shift.
            </div>
        </div>

        @if ($penjualanPerProduk->isEmpty())

            <div class="text-center" style="padding: 30px 10px;">
                <div style="font-weight: 600; margin-bottom: 6px;">
                    Belum ada penjualan
                </div>
                <div class="subjudul mb-0">
                    Belum ada produk yang terjual pada shift ini.
                </div>
            </div>

        @else

            <div style="overflow-x: auto;">
                <table class="tabel-kasir">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Qty</th>
                            <th>Total</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($penjualanPerProduk as $nama => $data)
                            <tr>
                                <td>
                                    <span style="font-weight: 600;">
                                        {{ $nama }}
                                    </span>
                                </td>

                                <td>
                                    {{ $data['qty'] }}
                                </td>

                                <td>
                                    <span class="angka">
                                        Rp {{ number_format($data['total'], 0, ',', '.') }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @endif
    </div>

</div>
@endsection