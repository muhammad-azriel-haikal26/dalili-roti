<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use App\Models\Transaksi;
use App\Models\PesananOnline;
use App\Models\Opname;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->query('tanggal', today()->format('Y-m-d'));

        $shifts = Shift::with('karyawan')
            ->whereDate('tanggal_operasional', $tanggal)
            ->orderBy('jam_mulai')
            ->get();

        $shiftIds = $shifts->pluck('id');

        // 1.Transaksi Offline Kasir Meja
        $transaksis = Transaksi::whereIn('shift_id', $shiftIds)
            ->where('status', 'normal')
            ->with('detail')
            ->get();

        // 2.Pesanan Online Selesai pada shift-shift tersebut
        $pesanans = PesananOnline::whereIn('shift_id', $shiftIds)
            ->where('status', 'selesai')
            ->with('details')
            ->get();

        $totalCash = $transaksis->where('metode_bayar', 'cash')->sum('total')
            + $pesanans->where('metode_bayar', 'cash')->sum('subtotal');

        $totalQris = $transaksis->where('metode_bayar', 'qris')->sum('total')
            + $pesanans->where('metode_bayar', 'qris')->sum('subtotal');

        $itemsOffline = $transaksis->flatMap(fn ($t) => $t->detail);
        $itemsOnline  = $pesanans->flatMap(fn ($p) => $p->details);

        $penjualanPerProduk = $itemsOffline->concat($itemsOnline)
            ->groupBy('nama_produk')
            ->map(fn ($items) => [
                'qty' => $items->sum('qty'),
                'total' => $items->sum('subtotal'),
            ])
            ->sortByDesc('qty');

        return view('admin.laporan.index', [
            'tanggal' => $tanggal,
            'shifts' => $shifts,
            'jumlahTransaksi' => $transaksis->count() + $pesanans->count(),
            'totalCash' => $totalCash,
            'totalQris' => $totalQris,
            'totalKeseluruhan' => $totalCash + $totalQris,
            'penjualanPerProduk' => $penjualanPerProduk,
        ]);
    }

    public function show(Shift $shift)
    {
        $shift->load('karyawan');

        // 1. Transaksi Offline Kasir Meja
        $transaksis = $shift->transaksis()
            ->where('status', 'normal')
            ->with('detail')
            ->get();

        // 2. Pesanan Online Selesai pada shift ini
        $pesanans = $shift->pesananOnlines()
            ->where('status', 'selesai')
            ->with('details')
            ->get();

        $totalCashOffline = $transaksis->where('metode_bayar', 'cash')->sum('total');
        $totalCashOnline  = $pesanans->where('metode_bayar', 'cash')->sum('subtotal');
        $totalCash        = $totalCashOffline + $totalCashOnline;

        $totalQrisOffline = $transaksis->where('metode_bayar', 'qris')->sum('total');
        $totalQrisOnline  = $pesanans->where('metode_bayar', 'qris')->sum('subtotal');
        $totalQris        = $totalQrisOffline + $totalQrisOnline;

        $itemsOffline = $transaksis->flatMap(fn ($t) => $t->detail);
        $itemsOnline  = $pesanans->flatMap(fn ($p) => $p->details);

        $penjualanPerProduk = $itemsOffline->concat($itemsOnline)
            ->groupBy('nama_produk')
            ->map(fn ($items) => [
                'qty' => $items->sum('qty'),
                'total' => $items->sum('subtotal'),
            ])
            ->sortByDesc('qty');

        $opname = Opname::where('shift_id', $shift->id)
            ->with('detail.produk')
            ->first();

        $laporanStok = $this->hitungPergerakanStok($shift);

        return view('admin.laporan.show', [
            'shift' => $shift,
            'jumlahTransaksi' => $transaksis->count() + $pesanans->count(),
            'jumlahTransaksiOffline' => $transaksis->count(),
            'jumlahTransaksiOnline' => $pesanans->count(),
            'totalCash' => $totalCash,
            'totalCashOffline' => $totalCashOffline,
            'totalCashOnline' => $totalCashOnline,
            'totalQris' => $totalQris,
            'totalQrisOffline' => $totalQrisOffline,
            'totalQrisOnline' => $totalQrisOnline,
            'totalKeseluruhan' => $totalCash + $totalQris,
            'penjualanPerProduk' => $penjualanPerProduk,
            'opname' => $opname,
            'laporanStok' => $laporanStok,
        ]);
    }

    public function pdf(Shift $shift)
    {
        $shift->load('karyawan');

        // 1. Transaksi Offline Kasir Meja
        $transaksis = $shift->transaksis()->where('status', 'normal')->with('detail')->get();

        // 2. Pesanan Online Selesai pada shift ini
        $pesanans = $shift->pesananOnlines()->where('status', 'selesai')->with('details')->get();

        $totalCash = $transaksis->where('metode_bayar', 'cash')->sum('total')
            + $pesanans->where('metode_bayar', 'cash')->sum('subtotal');

        $totalQris = $transaksis->where('metode_bayar', 'qris')->sum('total')
            + $pesanans->where('metode_bayar', 'qris')->sum('subtotal');

        $itemsOffline = $transaksis->flatMap(fn ($t) => $t->detail);
        $itemsOnline  = $pesanans->flatMap(fn ($p) => $p->details);

        $penjualanPerProduk = $itemsOffline->concat($itemsOnline)
            ->groupBy('nama_produk')
            ->map(fn ($items) => ['qty' => $items->sum('qty'), 'total' => $items->sum('subtotal')])
            ->sortByDesc('qty');

        $opname = Opname::where('shift_id', $shift->id)->with('detail.produk')->first();
        $laporanStok = $this->hitungPergerakanStok($shift);

        $pdf = Pdf::loadView('admin.laporan.shift-pdf', [
            'shift' => $shift,
            'totalCash' => $totalCash,
            'totalQris' => $totalQris,
            'totalKeseluruhan' => $totalCash + $totalQris,
            'jumlahTransaksi' => $transaksis->count() + $pesanans->count(),
            'penjualanPerProduk' => $penjualanPerProduk,
            'opname' => $opname,
            'laporanStok' => $laporanStok,
        ]);

        return $pdf->download('laporan-shift-' . $shift->id . '.pdf');
    }

    /**
     * Hitung pergerakan stok berbasis ledger mutasi_stoks
     */
    private function hitungPergerakanStok(Shift $shift): array
    {
        $batasAkhir = $shift->jam_selesai ?? now();

        $semuaMutasiHariItu = \App\Models\MutasiStok::where('tanggal_operasional', $shift->tanggal_operasional)
            ->whereHas('produk', fn ($q) => $q->where('aktif', true))
            ->with('produk')
            ->get();

        $produks = \App\Models\Produk::where('aktif', true)->orderBy('nama')->get();

        $hasil = [];

        foreach ($produks as $produk) {
            $mutasiProduk = $semuaMutasiHariItu->where('produk_id', $produk->id);

            $stokAwal = (int) $mutasiProduk
                ->filter(fn ($m) => $m->waktu->lt($shift->jam_mulai))
                ->sum('qty');

            $selamaShift = $mutasiProduk->filter(fn ($m) =>
                $m->waktu->gte($shift->jam_mulai) && $m->waktu->lte($batasAkhir)
            );

            $restock = (int) $selamaShift->where('tipe', 'restock')->sum('qty');

            // =========================================================================
            // [BARU / DIPERBAIKI]: Hitung penjualan bersih (offline + online dikurangi pembatalan/void)
            // =========================================================================
            $terjual = (int) abs($selamaShift->whereIn('tipe', ['penjualan', 'penjualan_online', 'pembatalan'])->sum('qty'));
            // =========================================================================

            $rusak = (int) abs($selamaShift->where('tipe', 'rusak')->sum('qty'));
            $koreksi = (int) $selamaShift->where('tipe', 'koreksi_opname')->sum('qty');

            $stokAkhir = $stokAwal + (int) $selamaShift->sum('qty');

            if ($stokAwal === 0 && $selamaShift->isEmpty()) {
                continue;
            }

            $hasil[] = [
                'nama' => $produk->nama,
                'stok_awal' => $stokAwal,
                'restock' => $restock,
                'terjual' => $terjual,
                'rusak' => $rusak,
                'koreksi' => $koreksi,
                'stok_akhir' => $stokAkhir,
            ];
        }

        return $hasil;
    }
}