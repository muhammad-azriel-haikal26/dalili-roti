<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\PesananOnline;
use App\Models\Produk;
use App\Models\MutasiStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VoidTransaksiController extends Controller
{
    // Admin Menyetujui (ACC) Pembatalan QRIS Meja (Offline)
    public function setujui(Request $request, Transaksi $transaksi)
    {
        if ($transaksi->status !== 'menunggu_void') {
            return back()->with('error', 'Transaksi ini tidak dalam status menunggu persetujuan.');
        }

        DB::transaction(function () use ($transaksi) {
            $transaksi->update([
                'status' => 'dibatalkan',
                'dibatalkan_oleh' => Auth::id(),
                'alasan_pembatalan' => '[Disetujui Admin: ' . Auth::user()->nama . '] ' . $transaksi->alasan_pembatalan,
            ]);

            // Kembalikan seluruh stok roti ke etalase & catat mutasi pembatalan
            foreach ($transaksi->detail as $item) {
                MutasiStok::create([
                    'produk_id' => $item->produk_id,
                    'tanggal_operasional' => $transaksi->tanggal_operasional,
                    'waktu' => now(),
                    'tipe' => 'pembatalan',
                    'qty' => $item->qty,
                    'karyawan_id' => Auth::id(),
                    'shift_id' => $transaksi->shift_id,
                    'transaksi_id' => $transaksi->id,
                    'keterangan' => 'Void QRIS di-ACC Admin: ' . $transaksi->no_struk,
                ]);

                Produk::where('id', $item->produk_id)->increment('stok_cache', $item->qty);
            }
        });

        return back()->with('sukses', "Transaksi QRIS {$transaksi->no_struk} berhasil disetujui untuk dibatalkan (VOID). Roti telah dikembalikan ke etalase.");
    }

    // Admin Menolak Pembatalan QRIS Meja (Offline)
    public function tolak(Request $request, Transaksi $transaksi)
    {
        if ($transaksi->status !== 'menunggu_void') {
            return back()->with('error', 'Transaksi ini tidak dalam status menunggu persetujuan.');
        }

        $request->validate([
            'alasan_tolak' => 'required|string|max:255',
        ]);

        $transaksi->update([
            'status' => 'normal',
            'alasan_pembatalan' => null,
        ]);

        return back()->with('sukses', "Permintaan void untuk {$transaksi->no_struk} telah DITOLAK. Transaksi tetap berstatus normal.");
    }

    // Admin Menyetujui (ACC) Pembatalan Pesanan Online (QRIS)
    public function setujuiOnline(Request $request, PesananOnline $pesanan)
    {
        if ($pesanan->status !== 'menunggu_void') {
            return back()->with('error', 'Pesanan ini tidak dalam status menunggu persetujuan pembatalan.');
        }

        DB::transaction(function () use ($pesanan) {
            $pesanan->update([
                'status' => 'dibatalkan',
                'dibatalkan_oleh' => Auth::id(),
                'alasan_pembatalan' => '[Disetujui Admin: ' . Auth::user()->nama . '] ' . $pesanan->alasan_pembatalan,
            ]);

            // Kembalikan seluruh stok roti ke etalase & catat mutasi pembatalan
            foreach ($pesanan->details as $item) {
                $produk = Produk::find($item->produk_id);
                if ($produk) {
                    $produk->increment('stok_cache', $item->qty);

                    MutasiStok::create([
                        'produk_id' => $produk->id,
                        'tanggal_operasional' => today(),
                        'waktu' => now(),
                        'tipe' => 'pembatalan',
                        'qty' => $item->qty,
                        'karyawan_id' => Auth::id(),
                        'shift_id' => $pesanan->shift_id,
                        'pesanan_online_id' => $pesanan->id,
                        'keterangan' => 'Void Online di-ACC Admin: ' . $pesanan->kode_pesanan,
                    ]);
                }
            }
        });

        return back()->with('sukses', "Pesanan Online {$pesanan->kode_pesanan} berhasil disetujui untuk dibatalkan (VOID). Roti telah dikembalikan ke etalase. Harap segera proses pengembalian dana (refund) ke pelanggan.");
    }

    // Admin Menolak Pembatalan Pesanan Online (QRIS)
    public function tolakOnline(Request $request, PesananOnline $pesanan)
    {
        if ($pesanan->status !== 'menunggu_void') {
            return back()->with('error', 'Pesanan ini tidak dalam status menunggu persetujuan pembatalan.');
        }

        $pesanan->update([
            'status' => $pesanan->status_sebelum_void ?? 'diproses',
            'status_sebelum_void' => null,
            'alasan_pembatalan' => null,
        ]);

        return back()->with('sukses', "Permintaan void untuk pesanan {$pesanan->kode_pesanan} telah DITOLAK. Pesanan kembali aktif.");
    }
}