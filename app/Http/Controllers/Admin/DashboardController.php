<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Produk;
use App\Models\PesananOnline;
use App\Models\BukaToko;
use App\Models\TutupToko;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // 1.Transaksi Offline Kasir Meja Hari Ini
        $transaksiHariIni = Transaksi::whereDate('tanggal_operasional', today())
            ->where('status', 'normal')
            ->get();

        // 2.Pesanan Online yang Berhasil Selesai Hari Ini
        $pesananOnlineHariIni = PesananOnline::whereDate('created_at', today())
            ->where('status', 'selesai')
            ->get();

        $totalPenjualanHariIni = $transaksiHariIni->sum('total') + $pesananOnlineHariIni->sum('subtotal');
        $jumlahTransaksiHariIni = $transaksiHariIni->count() + $pesananOnlineHariIni->count();

        $produkStokMenipis = Produk::where('aktif', true)
            ->whereColumn('stok_cache', '<=', 'stok_minimum')
            ->get();

       
        // Ambil pengajuan VOID QRIS yang menunggu persetujuan (Meja Offline & Online)
        $permintaanVoid = Transaksi::where('status', 'menunggu_void')
            ->with(['karyawan', 'detail'])
            ->orderByDesc('updated_at')
            ->get();

        $permintaanVoidOnline = PesananOnline::where('status', 'menunggu_void')
            ->with(['pelanggan', 'diprosesOleh', 'dibatalkanOleh', 'details'])
            ->orderByDesc('updated_at')
            ->get();

        // Hitung pesanan online aktif yang sedang berjalan / butuh perhatian
        $pesananOnlinePerluAksi = PesananOnline::whereIn('status', ['menunggu', 'diproses', 'siap_diambil', 'dikirim'])->count();

        // Status Operasional Toko Hari Ini (belum_buka | buka | tutup)
        $statusTokoHariIni = BukaToko::statusHariIni();
        $infoBukaToko = BukaToko::whereDate('tanggal_operasional', today())->with('dibukaOleh')->first();
        $infoTutupToko = TutupToko::whereDate('tanggal_operasional', today())->with('dilakukanOleh')->first();
        $totalStokRoti = (int) Produk::where('aktif', true)->sum('stok_cache');

        return view('admin.dashboard', [
            'totalPenjualanHariIni' => $totalPenjualanHariIni,
            'jumlahTransaksiHariIni' => $jumlahTransaksiHariIni,
            'jumlahOffline' => $transaksiHariIni->count(),
            'jumlahOnline' => $pesananOnlineHariIni->count(),
            'produkStokMenipis' => $produkStokMenipis,
            'permintaanVoid' => $permintaanVoid,
            'permintaanVoidOnline' => $permintaanVoidOnline,
            'pesananOnlinePerluAksi' => $pesananOnlinePerluAksi,
            'statusTokoHariIni' => $statusTokoHariIni,
            'infoBukaToko' => $infoBukaToko,
            'infoTutupToko' => $infoTutupToko,
            'totalStokRoti' => $totalStokRoti,
        ]);
    }

    /**
     * Buka Operasional Toko untuk Hari Ini
     */
    public function bukaToko(Request $request)
    {
        $status = BukaToko::statusHariIni();

        if ($status === 'tutup') {
            return back()->with('error', 'Toko hari ini sudah pernah ditutup. Operasional harian tidak dapat dibuka kembali di hari yang sama.');
        }

        if ($status === 'buka') {
            return back()->with('error', 'Toko hari ini sudah dalam status buka operasional.');
        }

        $request->validate([
            'catatan' => 'nullable|string|max:500',
        ]);

        BukaToko::create([
            'tanggal_operasional' => today(),
            'waktu' => now(),
            'dibuka_oleh' => Auth::id(),
            'catatan' => $request->input('catatan'),
        ]);

        return back()->with('sukses', 'Operasional Toko Berhasil Dibuka! Kasir sekarang dapat membuka shift dan pelanggan online dapat melakukan pemesanan.');
    }

    // Endpoint AJAX Polling Real-time Notifikasi Admin (Permintaan VOID Online & Offline)
    public function cekNotifikasi()
    {
        $jumlahVoidOnline = PesananOnline::where('status', 'menunggu_void')->count();
        $voidOnlineTerbaru = PesananOnline::where('status', 'menunggu_void')
            ->with('pelanggan')
            ->latest('updated_at')
            ->first();

        $jumlahVoidOffline = Transaksi::where('status', 'menunggu_void')->count();
        $voidOfflineTerbaru = Transaksi::where('status', 'menunggu_void')
            ->with('karyawan')
            ->latest('updated_at')
            ->first();

        $jumlahPesananOnlineMenunggu = PesananOnline::where('status', 'menunggu')->count();

        return response()->json([
            'jumlah_void_total' => $jumlahVoidOnline + $jumlahVoidOffline,
            'jumlah_void_online' => $jumlahVoidOnline,
            'void_online_terbaru' => $voidOnlineTerbaru ? [
                'id' => $voidOnlineTerbaru->id,
                'kode_pesanan' => $voidOnlineTerbaru->kode_pesanan,
                'nama_pelanggan' => $voidOnlineTerbaru->pelanggan->nama ?? 'Pelanggan',
                'alasan' => $voidOnlineTerbaru->alasan_pembatalan ?? 'Tidak ada alasan',
                'total_format' => number_format($voidOnlineTerbaru->total, 0, ',', '.'),
                'url_detail' => route('admin.pemesanan.show', $voidOnlineTerbaru->id),
            ] : null,
            'jumlah_void_offline' => $jumlahVoidOffline,
            'void_offline_terbaru' => $voidOfflineTerbaru ? [
                'id' => $voidOfflineTerbaru->id,
                'no_struk' => $voidOfflineTerbaru->no_struk,
                'kasir' => $voidOfflineTerbaru->karyawan->nama ?? 'Kasir',
                'total_format' => number_format($voidOfflineTerbaru->total, 0, ',', '.'),
            ] : null,
            'pesanan_online_menunggu' => $jumlahPesananOnlineMenunggu,
        ]);
    }
}