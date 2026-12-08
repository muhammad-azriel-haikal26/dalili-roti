<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use App\Models\Produk;
use App\Models\Opname;
use App\Models\OpnameDetail;
use App\Models\MutasiStok;
use App\Models\PesananOnline; 
use App\Models\BukaToko;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ShiftController extends Controller
{
    public function create()
    {
        // 1. Cek status operasional toko hari ini
        $statusToko = BukaToko::statusHariIni();

        if ($statusToko === 'belum_buka') {
            return response()->view('kasir.status-toko', [
                'status' => 'belum_buka',
            ]);
        }

        if ($statusToko === 'tutup') {
            return response()->view('kasir.status-toko', [
                'status' => 'tutup',
            ]);
        }

        // 2. Cek apakah ada shift yang sedang berlangsung di toko (Single Active Shift)
        $shiftSedangAktif = Shift::where('status', 'berlangsung')->with('karyawan')->first();

        if ($shiftSedangAktif) {
            if ($shiftSedangAktif->karyawan_id === Auth::id()) {
                return redirect()->route('kasir.index');
            }

            return response()->view('kasir.status-toko', [
                'status' => 'shift_terkunci',
                'shiftAktif' => $shiftSedangAktif,
            ]);
        }

        return view('kasir.buka-shift');
    }

    public function store(Request $request)
    {
        // 1. Proteksi status toko
        if (!BukaToko::isBuka()) {
            return back()->withErrors(['modal_awal' => 'Operasional toko saat ini tidak dalam status buka.']);
        }

        // 2. Proteksi Single Active Shift
        $shiftSedangAktif = Shift::where('status', 'berlangsung')->with('karyawan')->first();
        if ($shiftSedangAktif) {
            if ($shiftSedangAktif->karyawan_id === Auth::id()) {
                return redirect()->route('kasir.index');
            }
            return back()->withErrors(['modal_awal' => 'Gagal membuka shift. Shift kasir saat ini sedang aktif oleh ' . ($shiftSedangAktif->karyawan->nama ?? 'kasir lain') . '.']);
        }

        $request->validate([
            'modal_awal' => 'required|numeric|min:0',
        ]);

        Shift::create([
            'karyawan_id' => Auth::id(),
            'tanggal_operasional' => Carbon::today(),
            'jam_mulai' => now(),
            'modal_awal' => $request->modal_awal,
            'status' => 'berlangsung',
        ]);

        return redirect()->route('kasir.index');
    }

    public function tutupForm(Request $request)
    {
        $shift = $request->shift_aktif;
        $produks = Produk::where('aktif', true)->orderBy('nama')->get();

        // 1. Hitung uang cash dari transaksi meja (offline kasir)
        $totalCashOffline = $shift->transaksis()
            ->where('status', 'normal')
            ->where('metode_bayar', 'cash')
            ->sum('total');

        // 2. Hitung uang cash dari pesanan online yang diselesaikan di shift ini
        $totalCashOnline = PesananOnline::where('shift_id', $shift->id)
            ->where('status', 'selesai')
            ->where('metode_bayar', 'cash')
            ->sum('subtotal');

        // 3. Kas laci seharusnya adalah gabungan modal + tunai offline + tunai online (omzet roti)
        $kasSeharusnya = $shift->modal_awal + $totalCashOffline + $totalCashOnline;

        // Cek apakah ada pesanan online yang masih berjalan/belum diselesaikan
        $pesananBelumSelesaiCount = PesananOnline::whereIn('status', ['menunggu', 'diproses', 'siap_diambil', 'dikirim'])->count();

        return view('kasir.tutup-shift', [
            'shift' => $shift,
            'produks' => $produks,
            'kasSeharusnya' => $kasSeharusnya,
            'totalCashOffline' => $totalCashOffline,
            'totalCashOnline' => $totalCashOnline,
            'pesananBelumSelesaiCount' => $pesananBelumSelesaiCount,
        ]);
    }

    public function tutupStore(Request $request)
    {
        $shift = $request->shift_aktif;

        $request->validate([
            'kas_fisik' => 'required|numeric|min:0',
            'stok_fisik' => 'required|array',
            'stok_fisik.*' => 'required|numeric|min:0',
            'catatan' => 'nullable|string',
        ]);

        $ringkasanStok = DB::transaction(function () use ($request, $shift) {

            // Hitung total kas gabungan offline dan online
            $totalCashOffline = $shift->transaksis()
                ->where('status', 'normal')
                ->where('metode_bayar', 'cash')
                ->sum('total');

            $totalCashOnline = PesananOnline::where('shift_id', $shift->id)
                ->where('status', 'selesai')
                ->where('metode_bayar', 'cash')
                ->sum('subtotal');

            $kasSeharusnya = $shift->modal_awal + $totalCashOffline + $totalCashOnline;
            $selisihKas = $request->kas_fisik - $kasSeharusnya;

            $opname = Opname::create([
                'shift_id' => $shift->id,
                'waktu' => now(),
                'dilakukan_oleh' => Auth::id(),
                'catatan' => $request->catatan,
            ]);

            $ringkasanStok = [];

            foreach ($request->stok_fisik as $produkId => $fisik) {
                $produk = Produk::find($produkId);
                $sistem = $produk->stok_cache;
                $selisih = (int) $fisik - (int) $sistem;

                OpnameDetail::create([
                    'opname_id' => $opname->id,
                    'produk_id' => $produkId,
                    'stok_sistem' => $sistem,
                    'stok_fisik' => $fisik,
                    'selisih' => $selisih,
                ]);

                if ($selisih !== 0) {
                    MutasiStok::create([
                        'produk_id' => $produkId,
                        'tanggal_operasional' => today(),
                        'waktu' => now(),
                        'tipe' => 'koreksi_opname',
                        'qty' => $selisih,
                        'karyawan_id' => Auth::id(),
                        'shift_id' => $shift->id,
                        'opname_id' => $opname->id,
                        'keterangan' => 'Opname tutup shift',
                    ]);

                    $produk->update(['stok_cache' => $fisik]);
                    $produk->cekNotifikasiRestock();
                }

                $ringkasanStok[] = [
                    'nama' => $produk->nama,
                    'sistem' => $sistem,
                    'fisik' => $fisik,
                    'selisih' => $selisih,
                ];
            }

            $shift->update([
                'jam_selesai' => now(),
                'kas_akhir_fisik' => $request->kas_fisik,
                'kas_akhir_sistem' => $kasSeharusnya,
                'selisih_kas' => $selisihKas,
                'status' => 'selesai',
                'ditutup_oleh' => Auth::id(),
            ]);

            return $ringkasanStok;
        });

        $shift->refresh();

        // Rangkuman akhir shift mencakup offline + online (omzet roti murni, di luar ongkir kurir)
        $totalCashOffline = $shift->transaksis()->where('status', 'normal')->where('metode_bayar', 'cash')->sum('total');
        $totalCashOnline  = PesananOnline::where('shift_id', $shift->id)->where('status', 'selesai')->where('metode_bayar', 'cash')->sum('subtotal');
        $totalCash = $totalCashOffline + $totalCashOnline;

        $totalQrisOffline = $shift->transaksis()->where('status', 'normal')->where('metode_bayar', 'qris')->sum('total');
        $totalQrisOnline  = PesananOnline::where('shift_id', $shift->id)->where('status', 'selesai')->where('metode_bayar', 'qris')->sum('subtotal');
        $totalQris = $totalQrisOffline + $totalQrisOnline;

        $jumlahTransaksi = $shift->transaksis()->where('status', 'normal')->count()
            + PesananOnline::where('shift_id', $shift->id)->where('status', 'selesai')->count();

        return view('kasir.tutup-shift-selesai', [
            'shift' => $shift->fresh(),
            'ringkasanStok' => $ringkasanStok,
            'totalCash' => $totalCash,
            'totalQris' => $totalQris,
            'jumlahTransaksi' => $jumlahTransaksi,
        ]);
    }
}