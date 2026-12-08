<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Struk Pesanan Online - {{ $pesanan->kode_pesanan }}</title>
    <style>
        @page {
            margin: 6px;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            line-height: 1.35;
            color: #000;
            margin: 0;
            padding: 4px;
        }
        .center {
            text-align: center;
        }
        .brand {
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 1px;
            margin-bottom: 2px;
        }
        .title {
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 3px;
        }
        .sub-header {
            font-size: 10px;
        }
        .box-tag {
            border: 1px dashed #000;
            padding: 4px;
            margin: 6px 0;
            text-align: center;
            font-size: 9.5px;
            font-weight: bold;
        }
        hr {
            border: none;
            border-top: 1px dashed #000;
            margin: 6px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }
        td {
            padding: 1.5px 0;
            vertical-align: top;
        }
        .text-left {
            text-align: left;
        }
        .text-right {
            text-align: right;
        }
        .nowrap {
            white-space: nowrap;
        }
        .bold {
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="center">
        <div class="brand">{{ strtoupper($toko['nama']) }}</div>
        <div class="title">STRUK PESANAN ONLINE</div>
        <div class="sub-header">{{ $pesanan->kode_pesanan }}</div>
        <div class="sub-header">{{ $pesanan->created_at->format('d M Y, H:i') }}</div>
    </div>

    <!-- Kotak Label Box / Identitas Pengambilan -->
    <div class="box-tag">
        LABEL BOX: {{ strtoupper($pesanan->pelanggan->nama) }}
    </div>

    <hr>

    <!-- Informasi Pemesan & Pengambilan -->
    <table>
        <tr>
            <td style="width: 32%;">Pemesan</td>
            <td style="width: 4%;">:</td>
            <td class="bold">{{ $pesanan->pelanggan->nama }}</td>
        </tr>
        <tr>
            <td>No. WA/HP</td>
            <td>:</td>
            <td>{{ $pesanan->pelanggan->no_hp }}</td>
        </tr>
        <tr>
            <td>Pengambilan</td>
            <td>:</td>
            <td class="bold">
                {{ $pesanan->jenis_pengambilan === 'cod' ? 'DIANTAR KURIR (COD)' : 'AMBIL DI TOKO' }}
            </td>
        </tr>
        @if ($pesanan->jenis_pengambilan === 'cod')
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td>{{ $pesanan->alamat_pengiriman ?? $pesanan->pelanggan->alamat ?? '-' }}</td>
            </tr>
        @endif
    </table>

    <hr>

    <!-- Rincian Produk Roti -->
    <table>
        @foreach ($pesanan->details as $item)
            <tr>
                <td class="text-left">{{ $item->nama_produk }} <span class="bold">x{{ $item->qty }}</span></td>
                <td class="text-right nowrap">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>

    <hr>

    <!-- Rincian Pembayaran & Total -->
    <table>
        <tr>
            <td class="text-left">Subtotal</td>
            <td class="text-right nowrap">{{ number_format($pesanan->subtotal, 0, ',', '.') }}</td>
        </tr>
        @if ($pesanan->ongkir > 0)
            <tr>
                <td class="text-left">Ongkir Kurir</td>
                <td class="text-right nowrap">{{ number_format($pesanan->ongkir, 0, ',', '.') }}</td>
            </tr>
        @endif
        <tr>
            <td class="text-left bold" style="font-size: 11px;">Total</td>
            <td class="text-right nowrap bold" style="font-size: 11px;">{{ number_format($pesanan->total, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="text-left">Metode</td>
            <td class="text-right nowrap bold">{{ strtoupper($pesanan->metode_bayar) }}</td>
        </tr>
        <tr>
            <td class="text-left">Status Bayar</td>
            <td class="text-right nowrap bold">
                @if ($pesanan->metode_bayar === 'cash')
                    BAYAR DI TEMPAT (COD)
                @else
                    LUNAS (QRIS)
                @endif
            </td>
        </tr>
    </table>

    <hr>

    <div class="center" style="font-size: 9px;">
        <div>Terima kasih atas pesanan Anda!</div>
        <div style="font-style: italic; margin-top: 2px;">Simpan / tempelkan pada box roti</div>
    </div>

</body>
</html>
