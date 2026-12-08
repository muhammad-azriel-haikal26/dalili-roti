<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Shift #{{ $shift->id }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 12px;
            color: #2b2320;
            line-height: 1.4;
            margin: 0;
            padding: 10px;
        }

        .header-laporan {
            border-bottom: 2px solid #b5652e;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }

        .judul-toko {
            font-size: 16px;
            font-weight: bold;
            color: #b5652e;
            text-transform: uppercase;
            margin: 0;
        }

        .sub-laporan {
            font-size: 13px;
            font-weight: bold;
            margin: 2px 0 0 0;
        }

        .info-shift {
            font-size: 11px;
            color: #666;
            margin-top: 4px;
        }

        h3 {
            font-size: 12.5px;
            font-weight: bold;
            margin: 14px 0 6px 0;
            border-bottom: 1px solid #ddd;
            padding-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        table.tabel-data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        table.tabel-data th {
            text-align: left;
            font-size: 11px;
            background-color: #f7f4ef;
            color: #555;
            padding: 5px 6px;
            border-bottom: 1px solid #ccc;
        }

        table.tabel-data td {
            padding: 5px 6px;
            border-bottom: 1px solid #eee;
            font-size: 11.5px;
        }

        .angka-kanan {
            text-align: right;
            font-variant-numeric: tabular-nums;
        }

        .baris-ringkas {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        .baris-ringkas td {
            padding: 3px 0;
            font-size: 11.5px;
        }

        .footer-pdf {
            margin-top: 20px;
            border-top: 1px dashed #ccc;
            padding-top: 8px;
            font-size: 10px;
            color: #888;
            text-align: right;
        }
    </style>
</head>
<body>

    <!-- Header Dokumen -->
    <div class="header-laporan">
        <h1 class="judul-toko">{{ $toko['nama'] }}</h1>
        <div class="sub-laporan">Laporan Rekapitulasi Shift Kasir</div>
        <div class="info-shift">
            Kasir: <strong>{{ $shift->karyawan->nama }}</strong> &middot;
            Tanggal: {{ $shift->tanggal_operasional->format('d/m/Y') }} &middot;
            Waktu: {{ $shift->jam_mulai->format('H:i') }} @if ($shift->jam_selesai) – {{ $shift->jam_selesai->format('H:i') }} @endif
        </div>
    </div>

    <!-- Rekapitulasi Keuangan Kas -->
    <h3>Rekap Kas Laci</h3>
    <table class="baris-ringkas">
        <tr>
            <td>Modal Awal Shift</td>
            <td class="angka-kanan">Rp {{ number_format($shift->modal_awal, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Penjualan Tunai (Cash)</td>
            <td class="angka-kanan">Rp {{ number_format($totalCash, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Penjualan Non-Tunai (QRIS)</td>
            <td class="angka-kanan">Rp {{ number_format($totalQris, 0, ',', '.') }}</td>
        </tr>
        @if ($shift->status === 'selesai')
            <tr style="border-top: 1px solid #ddd;">
                <td>Kas Akhir Seharusnya di Laci</td>
                <td class="angka-kanan">Rp {{ number_format($shift->kas_akhir_sistem, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Fisik Dihitung Kasir</td>
                <td class="angka-kanan">Rp {{ number_format($shift->kas_akhir_fisik, 0, ',', '.') }}</td>
            </tr>
            <tr style="font-weight: bold; border-top: 1px solid #333;">
                <td>Selisih Kas Akhir</td>
                <td class="angka-kanan">{{ $shift->selisih_kas > 0 ? '+' : '' }}Rp {{ number_format($shift->selisih_kas, 0, ',', '.') }}</td>
            </tr>
        @endif
    </table>

    <!-- Ringkasan Penjualan -->
    <h3>Ringkasan Penjualan</h3>
    <table class="baris-ringkas">
        <tr>
            <td>Jumlah Struk Transaksi</td>
            <td class="angka-kanan">{{ $jumlahTransaksi }} transaksi</td>
        </tr>
        <tr style="font-weight: bold;">
            <td>Total Pendapatan Omzet Roti</td>
            <td class="angka-kanan">Rp {{ number_format($totalKeseluruhan, 0, ',', '.') }}</td>
        </tr>
    </table>

    <!-- Rincian Produk Terjual -->
    <h3>Rincian Penjualan per Produk</h3>
    <table class="tabel-data">
        <thead>
            <tr>
                <th>Nama Produk</th>
                <th class="angka-kanan">Qty</th>
                <th class="angka-kanan">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($penjualanPerProduk as $nama => $d)
                <tr>
                    <td>{{ $nama }}</td>
                    <td class="angka-kanan">{{ $d['qty'] }}</td>
                    <td class="angka-kanan">Rp {{ number_format($d['total'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" style="text-align: center; color: #888;">Tidak ada penjualan pada shift ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Pergerakan Stok -->
    <h3>Pergerakan Stok Selama Shift</h3>
    <table class="tabel-data">
        <thead>
            <tr>
                <th>Produk</th>
                <th class="angka-kanan">Awal</th>
                <th class="angka-kanan">Restock</th>
                <th class="angka-kanan">Terjual</th>
                <th class="angka-kanan">Rusak</th>
                <th class="angka-kanan">Akhir</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($laporanStok as $row)
                <tr>
                    <td>{{ $row['nama'] }}</td>
                    <td class="angka-kanan">{{ $row['stok_awal'] }}</td>
                    <td class="angka-kanan">{{ $row['restock'] > 0 ? '+' . $row['restock'] : '-' }}</td>
                    <td class="angka-kanan">{{ $row['terjual'] > 0 ? $row['terjual'] : '-' }}</td>
                    <td class="angka-kanan">{{ $row['rusak'] > 0 ? $row['rusak'] : '-' }}</td>
                    <td class="angka-kanan" style="font-weight: bold;">{{ $row['stok_akhir'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: #888;">Tidak ada pergerakan stok tercatat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Hasil Opname -->
    @if ($opname)
        <h3>Hasil Stock Opname Fisik</h3>
        <table class="tabel-data">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th class="angka-kanan">Sistem</th>
                    <th class="angka-kanan">Fisik Nyata</th>
                    <th class="angka-kanan">Selisih</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($opname->detail as $d)
                    <tr>
                        <td>{{ $d->produk->nama ?? '-' }}</td>
                        <td class="angka-kanan">{{ $d->stok_sistem }}</td>
                        <td class="angka-kanan">{{ $d->stok_fisik }}</td>
                        <td class="angka-kanan" style="font-weight: bold;">{{ $d->selisih > 0 ? '+' : '' }}{{ $d->selisih }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer-pdf">
        Dicetak otomatis oleh Sistem Roti Dalili pada {{ now()->format('d/m/Y H:i') }}
    </div>

</body>
</html>