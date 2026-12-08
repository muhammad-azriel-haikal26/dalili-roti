<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Produk;
use App\Models\MutasiStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $shift = $request->shift_aktif;

        $transaksis = Transaksi::where('shift_id', $shift->id)
            ->orderByDesc('waktu')
            ->get();

        return view('kasir.transaksi.index', [
            'shift' => $shift,
            'transaksis' => $transaksis,
        ]);
    }

    public function show(Request $request, Transaksi $transaksi)
    {
        $shift = $request->shift_aktif;

        if ($transaksi->shift_id !== $shift->id) {
            abort(403, 'Anda tidak bisa mengakses transaksi shift lain.');
        }

        $transaksi->load(['detail', 'dibatalkanOleh']);

        return view('kasir.transaksi.show', [
            'shift' => $shift,
            'transaksi' => $transaksi,
        ]);
    }

    public function pdf(Request $request, Transaksi $transaksi)
    {
        $shift = $request->shift_aktif;

        if ($transaksi->shift_id !== $shift->id) {
            abort(403, 'Anda tidak bisa mengakses transaksi shift lain.');
        }

        $transaksi->load('detail');

        $pdf = Pdf::loadView('kasir.transaksi.struk-pdf', ['transaksi' => $transaksi])
            ->setPaper([0, 0, 226, 400]);

        return $pdf->download($transaksi->no_struk . '.pdf');
    }

    // VOID CASH: Dilakukan kasir sendiri seketika
    public function voidCash(Request $request, Transaksi $transaksi)
    {
        $shift = $request->shift_aktif;

        if ($transaksi->shift_id !== $shift->id) {
            return back()->withErrors(['umum' => 'Transaksi tidak berada pada shift aktif Anda.']);
        }

        if ($transaksi->status !== 'normal') {
            return back()->withErrors(['umum' => 'Transaksi ini sudah tidak berstatus normal.']);
        }

        if ($transaksi->metode_bayar !== 'cash') {
            return back()->withErrors(['umum' => 'Transaksi QRIS harus diajukan ke Admin.']);
        }

        $request->validate([
            'alasan' => 'required|string|max:255',
        ]);

        DB::transaction(function () use ($transaksi, $shift, $request) {
            $transaksi->update([
                'status' => 'dibatalkan',
                'dibatalkan_oleh' => Auth::id(),
                'alasan_pembatalan' => $request->alasan,
            ]);

            foreach ($transaksi->detail as $item) {
                MutasiStok::create([
                    'produk_id' => $item->produk_id,
                    'tanggal_operasional' => $shift->tanggal_operasional,
                    'waktu' => now(),
                    'tipe' => 'pembatalan',
                    'qty' => $item->qty,
                    'karyawan_id' => Auth::id(),
                    'shift_id' => $shift->id,
                    'transaksi_id' => $transaksi->id,
                    'keterangan' => 'Void tunai: ' . $transaksi->no_struk . ' (' . $request->alasan . ')',
                ]);

                Produk::where('id', $item->produk_id)->increment('stok_cache', $item->qty);
            }
        });

        return redirect()->route('kasir.transaksi.show', $transaksi->id)
            ->with('sukses', "Transaksi Cash {$transaksi->no_struk} berhasil dibatalkan. Roti dikembalikan ke etalase.");
    }

    // ajukan void QRIS (Mengirim permohonan ke Admin)
    public function ajukanVoid(Request $request, Transaksi $transaksi)
    {
        $shift = $request->shift_aktif;

        if ($transaksi->shift_id !== $shift->id) {
            return back()->withErrors(['umum' => 'Transaksi tidak berada pada shift aktif Anda.']);
        }

        if ($transaksi->status !== 'normal') {
            return back()->withErrors(['umum' => 'Transaksi ini sudah pernah dibatalkan atau sedang menunggu persetujuan.']);
        }

        if ($transaksi->metode_bayar !== 'qris') {
            return back()->withErrors(['umum' => 'Transaksi tunai bisa dibatalkan langsung tanpa pengajuan.']);
        }

        $request->validate([
            'alasan' => 'required|string|max:255',
        ]);

        // Ubah status jadi 'menunggu_void' dan simpan alasan pengajuan kasir
        $transaksi->update([
            'status' => 'menunggu_void',
            'alasan_pembatalan' => $request->alasan,
        ]);

        return redirect()->route('kasir.transaksi.show', $transaksi->id)
            ->with('sukses', "Pengajuan pembatalan QRIS telah dikirim ke Admin. Menunggu persetujuan Admin.");
    }
}