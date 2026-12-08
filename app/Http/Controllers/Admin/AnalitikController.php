<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\PesananOnline;
use App\Models\Produk;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AnalitikController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->query('periode', 'semua');
        $tanggalMulaiInput = $request->query('tanggal_mulai');
        $tanggalSelesaiInput = $request->query('tanggal_selesai');

        $labelPeriode = 'Semua Riwayat (Sep - Okt 2026)';
        $mulai = null;
        $selesai = null;

        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $mulai = Carbon::parse($tanggalMulaiInput)->startOfDay();
            $selesai = Carbon::parse($tanggalSelesaiInput)->endOfDay();
            $labelPeriode = $mulai->translatedFormat('d M Y') . ' – ' . $selesai->translatedFormat('d M Y');
        } elseif ($periode === 'bulan_ini') {
            $mulai = today()->startOfMonth();
            $selesai = today()->endOfMonth();
            $labelPeriode = 'Bulan Ini (' . today()->translatedFormat('F Y') . ')';
        } elseif ($periode === 'bulan_lalu') {
            $mulai = today()->subMonth()->startOfMonth();
            $selesai = today()->subMonth()->endOfMonth();
            $labelPeriode = 'Bulan Lalu (' . today()->subMonth()->translatedFormat('F Y') . ')';
        } elseif ($periode === '7_hari') {
            $mulai = today()->subDays(6)->startOfDay();
            $selesai = today()->endOfDay();
            $labelPeriode = '7 Hari Terakhir';
        }

        // 1. Ambil Data Transaksi Offline Kasir Meja
        $offlineQuery = Transaksi::where('status', 'normal');
        if ($mulai && $selesai) {
            $offlineQuery->whereBetween('tanggal_operasional', [$mulai->format('Y-m-d'), $selesai->format('Y-m-d')]);
        }
        $transaksis = $offlineQuery->with('detail')->get();

        // 2. Ambil Data Pesanan Online yang Sukses Selesai
        $onlineQuery = PesananOnline::where('status', 'selesai');
        if ($mulai && $selesai) {
            $onlineQuery->whereBetween('created_at', [$mulai->format('Y-m-d 00:00:00'), $selesai->format('Y-m-d 23:59:59')]);
        }
        $pesanans = $onlineQuery->with('details')->get();

        
        // A. 4 KPI CARDS (Z-Pattern Top)
        $totalOmsetOffline = (float) $transaksis->sum('total');
        $totalOmsetOnline  = (float) $pesanans->sum('subtotal');
        $totalOmset        = $totalOmsetOffline + $totalOmsetOnline;

        $totalTxOffline    = $transaksis->count();
        $totalTxOnline     = $pesanans->count();
        $totalTransaksi    = $totalTxOffline + $totalTxOnline;

        $aov = $totalTransaksi > 0 ? (int) round($totalOmset / $totalTransaksi) : 0;

        $itemsOffline = $transaksis->flatMap(fn ($t) => $t->detail);
        $itemsOnline  = $pesanans->flatMap(fn ($p) => $p->details);
        $totalRotiTerjual = (int) ($itemsOffline->sum('qty') + $itemsOnline->sum('qty'));

        
        // B. TREN PENJUALAN (Stacked Bar Chart)
        $chartTrenLabels = [];
        $chartTrenOffline = [];
        $chartTrenOnline = [];

        if ($periode === 'semua') {
            // Per Bulan
            $bulanList = collect(['2026-09', '2026-10']);

            foreach ($bulanList as $bln) {
                $carbonBln = Carbon::createFromFormat('Y-m', $bln);
                $chartTrenLabels[] = $carbonBln->translatedFormat('F Y');

                $chartTrenOffline[] = (float) $transaksis->filter(fn ($t) => $t->tanggal_operasional->format('Y-m') === $bln)->sum('total');
                $chartTrenOnline[]  = (float) $pesanans->filter(fn ($p) => $p->created_at->format('Y-m') === $bln)->sum('subtotal');
            }
        } else {
            // Harian dalam rentang yang dipilih
            $periodeHari = Carbon::parse($mulai)->daysUntil($selesai);
            foreach ($periodeHari as $date) {
                $tglStr = $date->format('Y-m-d');
                $chartTrenLabels[] = $date->format('d M');

                $chartTrenOffline[] = (float) $transaksis->filter(fn ($t) => $t->tanggal_operasional->format('Y-m-d') === $tglStr)->sum('total');
                $chartTrenOnline[]  = (float) $pesanans->filter(fn ($p) => $p->created_at->format('Y-m-d') === $tglStr)->sum('subtotal');
            }
        }

       
        // C. METODE PEMBAYARAN (Donut Chart)
        $cashTotal = (float) ($transaksis->where('metode_bayar', 'cash')->sum('total') + $pesanans->where('metode_bayar', 'cash')->sum('subtotal'));
        $qrisTotal = (float) ($transaksis->where('metode_bayar', 'qris')->sum('total') + $pesanans->where('metode_bayar', 'qris')->sum('subtotal'));

        
        // D. POLA JAM RAMAI / PEAK HOURS (Bar Chart)
        $jamLabels = [];
        $jamData = [];
        for ($h = 6; $h <= 21; $h++) {
            $labelJam = sprintf('%02d:00', $h);
            $jamLabels[] = $labelJam;

            $offlineCount = $transaksis->filter(fn ($t) => (int) $t->waktu->format('H') === $h)->count();
            $onlineCount  = $pesanans->filter(fn ($p) => (int) $p->created_at->format('H') === $h)->count();

            $jamData[] = $offlineCount + $onlineCount;
        }

        
        // E. PERFORMA PRODUK (Top 5 & Slow Mover)
        $semuaProdukAktif = Produk::where('aktif', true)->get();

        $produkAgg = $itemsOffline->concat($itemsOnline)
            ->groupBy('nama_produk')
            ->map(fn ($items) => [
                'nama' => $items->first()->nama_produk,
                'qty' => $items->sum('qty'),
                'total' => $items->sum('subtotal'),
            ]);

        $topProduk = $produkAgg->sortByDesc('qty')->take(5)->values();

        // Cari produk dengan penjualan paling sedikit (atau 0 penjualan)
        $slowProduk = $semuaProdukAktif->map(function ($prod) use ($produkAgg) {
            $terjual = $produkAgg->get($prod->nama);
            return [
                'nama' => $prod->nama,
                'stok_sisa' => $prod->stok_cache,
                'qty' => $terjual ? $terjual['qty'] : 0,
                'total' => $terjual ? $terjual['total'] : 0,
            ];
        })->sortBy('qty')->take(5)->values();

        return view('admin.analitik.index', [
            'periode' => $periode,
            'labelPeriode' => $labelPeriode,
            'tanggalMulaiInput' => $tanggalMulaiInput,
            'tanggalSelesaiInput' => $tanggalSelesaiInput,

            // KPI
            'totalOmset' => $totalOmset,
            'totalOmsetOffline' => $totalOmsetOffline,
            'totalOmsetOnline' => $totalOmsetOnline,
            'totalTransaksi' => $totalTransaksi,
            'totalTxOffline' => $totalTxOffline,
            'totalTxOnline' => $totalTxOnline,
            'aov' => $aov,
            'totalRotiTerjual' => $totalRotiTerjual,

            // Data Charts (JSON ready)
            'chartTrenLabels' => $chartTrenLabels,
            'chartTrenOffline' => $chartTrenOffline,
            'chartTrenOnline' => $chartTrenOnline,

            'cashTotal' => $cashTotal,
            'qrisTotal' => $qrisTotal,

            'jamLabels' => $jamLabels,
            'jamData' => $jamData,

            // Produk Leaderboard
            'topProduk' => $topProduk,
            'slowProduk' => $slowProduk,
        ]);
    }
}
