<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Struk Transaksi - {{ $transaksi->no_struk }}</title>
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
        .sub-header {
            font-size: 10px;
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
        <div class="sub-header">{{ $transaksi->no_struk }}</div>
        <div class="sub-header">{{ $transaksi->waktu->format('d M Y, H:i') }}</div>
    </div>

    <hr>

    <table>
        @foreach ($transaksi->detail as $item)
            <tr>
                <td class="text-left">{{ $item->nama_produk }} <span class="bold">x{{ $item->qty }}</span></td>
                <td class="text-right nowrap">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>

    @if ($transaksi->metode_bayar === 'cash' && $transaksi->uang_diterima !== null)
        <hr>
        <table>
            <tr>
                <td class="text-left">Diterima</td>
                <td class="text-right nowrap">Rp {{ number_format($transaksi->uang_diterima, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="text-left">Kembalian</td>
                <td class="text-right nowrap">Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</td>
            </tr>
        </table>
    @endif

    <hr>

    <table>
        <tr>
            <td class="text-left bold" style="font-size: 11px;">Total</td>
            <td class="text-right nowrap bold" style="font-size: 11px;">{{ number_format($transaksi->total, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="text-left">Metode</td>
            <td class="text-right nowrap bold">{{ strtoupper($transaksi->metode_bayar) }}</td>
        </tr>
    </table>

    <hr>

    <div class="center" style="font-size: 10px;">
        Terima kasih!
    </div>

</body>
</html>