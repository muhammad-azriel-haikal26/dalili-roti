<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\PesananOnline;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $shift = $request->shift_aktif;

        // 1. Transaksi Offline Kasir Meja
        $transaksis = $shift->transaksis()
            ->where('status', 'normal')
            ->with('detail')
            ->get();

        // 2. Pesanan Online yang diselesaikan pada shift ini
        $pesanans = PesananOnline::where('shift_id', $shift->id)
            ->where('status', 'selesai')
            ->with('details')
            ->get();

        // Rincian Pembayaran Tunai (Cash) - Hanya subtotal roti yang masuk kas toko (ongkir milik kurir)
        $totalCashOffline = $transaksis->where('metode_bayar', 'cash')->sum('total');
        $totalCashOnline  = $pesanans->where('metode_bayar', 'cash')->sum('subtotal');
        $totalCash        = $totalCashOffline + $totalCashOnline;

        // Rincian Pembayaran Non-Tunai (QRIS) - Omzet roti saja
        $totalQrisOffline = $transaksis->where('metode_bayar', 'qris')->sum('total');
        $totalQrisOnline  = $pesanans->where('metode_bayar', 'qris')->sum('subtotal');
        $totalQris        = $totalQrisOffline + $totalQrisOnline;

        // Gabungkan seluruh item produk terjual (Offline + Online)
        $itemsOffline = $transaksis->flatMap(fn ($t) => $t->detail);
        $itemsOnline  = $pesanans->flatMap(fn ($p) => $p->details);

        $penjualanPerProduk = $itemsOffline->concat($itemsOnline)
            ->groupBy('nama_produk')
            ->map(fn ($items) => [
                'qty' => $items->sum('qty'),
                'total' => $items->sum('subtotal'),
            ])
            ->sortByDesc('qty');

        $jumlahTransaksiOffline = $transaksis->count();
        $jumlahTransaksiOnline  = $pesanans->count();
        $jumlahTransaksi        = $jumlahTransaksiOffline + $jumlahTransaksiOnline;

        return view('kasir.laporan.index', [
            'shift' => $shift,
            'jumlahTransaksi' => $jumlahTransaksi,
            'jumlahTransaksiOffline' => $jumlahTransaksiOffline,
            'jumlahTransaksiOnline' => $jumlahTransaksiOnline,
            'totalCash' => $totalCash,
            'totalCashOffline' => $totalCashOffline,
            'totalCashOnline' => $totalCashOnline,
            'totalQris' => $totalQris,
            'totalQrisOffline' => $totalQrisOffline,
            'totalQrisOnline' => $totalQrisOnline,
            'totalKeseluruhan' => $totalCash + $totalQris,
            'penjualanPerProduk' => $penjualanPerProduk,
            'kasSeharusnya' => $shift->modal_awal + $totalCash,
        ]);
    }
}
