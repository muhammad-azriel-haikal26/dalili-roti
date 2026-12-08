<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\MutasiStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RusakController extends Controller
{
    public function index(Request $request)
    {
        $shift = $request->shift_aktif;

        $produks = Produk::where('aktif', true)->orderBy('nama')->get();

        $riwayat = MutasiStok::with('produk')
            ->where('shift_id', $shift->id)
            ->where('tipe', 'rusak')
            ->orderByDesc('waktu')
            ->get();

        return view('kasir.rusak.index', [
            'shift' => $shift,
            'produks' => $produks,
            'riwayat' => $riwayat,
        ]);
    }

    public function store(Request $request)
    {
        $shift = $request->shift_aktif;

        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
            'alasan' => 'required|in:jatuh,gosong,dikembalikan,kadaluwarsa,lainnya',
            'catatan' => 'nullable|string|max:255',
        ]);

        $produk = Produk::findOrFail($request->produk_id);

        $labelAlasan = [
            'jatuh' => 'Jatuh',
            'gosong' => 'Gosong',
            'dikembalikan' => 'Dikembalikan Pelanggan',
            'kadaluwarsa' => 'Kadaluwarsa',
            'lainnya' => 'Lainnya',
        ][$request->alasan];

        $keterangan = $labelAlasan;
        if ($request->filled('catatan')) {
            $keterangan .= ' — ' . $request->catatan;
        }

        MutasiStok::create([
            'produk_id' => $produk->id,
            'tanggal_operasional' => $shift->tanggal_operasional,
            'waktu' => now(),
            'tipe' => 'rusak',
            'qty' => -$request->jumlah,
            'karyawan_id' => Auth::id(),
            'shift_id' => $shift->id,
            'keterangan' => $keterangan,
        ]);

        $produk->decrement('stok_cache', $request->jumlah);

        // stok yang tiba-tiba berkurang karena rusak bisa juga bikin stok menipis
        $produk->fresh()->cekNotifikasiRestock();

        return redirect()->route('kasir.rusak.index')->with('sukses', 'Laporan berhasil dicatat.');
    }
}