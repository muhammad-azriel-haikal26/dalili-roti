<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shift Selesai — Toko Roti</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kasir.css') }}">
</head>
<body>

<div class="konten-kasir" style="max-width:640px; margin:0 auto;">
    <h1>Shift selesai</h1>
    <p class="subjudul">
        {{ $shift->jam_mulai->format('H.i') }} – {{ $shift->jam_selesai->format('H.i') }},
        {{ $shift->tanggal_operasional->format('d F Y') }}
    </p>

    <div class="kartu mb-3">
        <h3>Penjualan</h3>
        <div class="baris-item"><span>Jumlah transaksi</span><span class="angka">{{ $jumlahTransaksi }}</span></div>
        <div class="baris-item"><span>Penjualan cash</span><span class="angka">Rp {{ number_format($totalCash, 0, ',', '.') }}</span></div>
        <div class="baris-item" style="border-bottom:none;">
            <span>Penjualan QRIS</span><span class="angka">Rp {{ number_format($totalQris, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="kartu mb-3">
        <h3>Kas</h3>
        <div class="baris-item"><span>Seharusnya</span><span class="angka">Rp {{ number_format($shift->kas_akhir_sistem, 0, ',', '.') }}</span></div>
        <div class="baris-item"><span>Fisik dihitung</span><span class="angka">Rp {{ number_format($shift->kas_akhir_fisik, 0, ',', '.') }}</span></div>
        <div class="baris-item" style="border-bottom:none;">
            <strong>Selisih</strong>
            <strong class="angka {{ $shift->selisih_kas >= 0 ? 'teks-positif' : 'teks-negatif' }}">
                Rp {{ number_format($shift->selisih_kas, 0, ',', '.') }}
            </strong>
        </div>
    </div>

    <div class="kartu mb-3">
        <h3>Stok</h3>
        <table class="tabel-kasir">
            <thead><tr><th>Produk</th><th>Sistem</th><th>Fisik</th><th>Selisih</th></tr></thead>
            <tbody>
                @foreach ($ringkasanStok as $item)
                    <tr>
                        <td>{{ $item['nama'] }}</td>
                        <td>{{ $item['sistem'] }}</td>
                        <td>{{ $item['fisik'] }}</td>
                        <td class="angka {{ $item['selisih'] >= 0 ? 'teks-positif' : 'teks-negatif' }}">
                            {{ $item['selisih'] > 0 ? '+' : '' }}{{ $item['selisih'] }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn-roti">Logout</button>
    </form>
</div>

</body>
</html>