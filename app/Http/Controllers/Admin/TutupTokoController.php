<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Shift;
use App\Models\MutasiStok;
use App\Models\TutupToko;
use App\Models\BukaToko;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TutupTokoController extends Controller
{
    public function form()
    {
        $tanggal = today();

        // Cek apakah toko belum pernah dibuka hari ini
        $belumBuka = BukaToko::isBelumBuka();

        // semua shift hari ini harus sudah selesai
        $adaShiftBerlangsung = Shift::whereDate('tanggal_operasional', $tanggal)
            ->where('status', 'berlangsung')
            ->exists();

        // satu hari hanya boleh ditutup sekali
        $sudahTutup = TutupToko::where('tanggal_operasional', $tanggal)->first();

        $produks = Produk::where('aktif', true)->orderBy('nama')->get();

        return view('admin.tutup-toko.form', [
            'belumBuka' => $belumBuka,
            'adaShiftBerlangsung' => $adaShiftBerlangsung,
            'sudahTutup' => $sudahTutup,
            'produks' => $produks,
        ]);
    }

    public function show(Request $request)
    {
        $tanggalInput = $request->query('tanggal');

        if ($tanggalInput) {
            try {
                $tanggal = \Carbon\Carbon::parse($tanggalInput)->toDateString();
            } catch (\Exception $e) {
                $tanggal = today()->toDateString();
            }
        } else {
            // Default: ambil tanggal tutup toko terakhir jika hari ini belum tutup
            $terakhirTutup = TutupToko::orderByDesc('tanggal_operasional')->first();
            $tanggal = $terakhirTutup ? $terakhirTutup->tanggal_operasional->format('Y-m-d') : today()->toDateString();
        }

        $tutupToko = TutupToko::with('dilakukanOleh')
            ->whereDate('tanggal_operasional', $tanggal)
            ->first();

        $wasteItems = MutasiStok::with(['produk.kategori', 'karyawan'])
            ->where('tipe', 'waste_tutup')
            ->whereDate('tanggal_operasional', $tanggal)
            ->get();

        $totalQtyWaste = $wasteItems->sum(function ($item) {
            return abs($item->qty);
        });

        $totalNominalWaste = $wasteItems->sum(function ($item) {
            return abs($item->qty) * ($item->produk->harga ?? 0);
        });

        // Daftar 30 tanggal tutup toko terakhir untuk navigasi cepat
        $riwayatTanggal = TutupToko::orderByDesc('tanggal_operasional')
            ->take(30)
            ->get(['tanggal_operasional', 'total_waste']);

        return view('admin.tutup-toko.show', [
            'tanggal' => $tanggal,
            'tutupToko' => $tutupToko,
            'wasteItems' => $wasteItems,
            'totalQtyWaste' => $totalQtyWaste,
            'totalNominalWaste' => $totalNominalWaste,
            'riwayatTanggal' => $riwayatTanggal,
        ]);
    }

    public function store(Request $request)
    {
        $tanggal = today();

        // proteksi toko belum dibuka
        if (BukaToko::isBelumBuka()) {
            return back()->withErrors(['umum' => 'Toko belum pernah dibuka hari ini.']);
        }

        // proteksi ganda di server, jangan hanya andalkan tampilan
        $adaShiftBerlangsung = Shift::whereDate('tanggal_operasional', $tanggal)
            ->where('status', 'berlangsung')
            ->exists();

        if ($adaShiftBerlangsung) {
            return back()->withErrors(['umum' => 'Masih ada shift yang berlangsung. Tutup semua shift terlebih dahulu.']);
        }

        if (TutupToko::where('tanggal_operasional', $tanggal)->exists()) {
            return back()->withErrors(['umum' => 'Toko hari ini sudah pernah ditutup.']);
        }

        $request->validate([
            'sisa' => 'required|array',
            'sisa.*' => 'required|integer|min:0',
        ]);

        $hasil = DB::transaction(function () use ($request, $tanggal) {
            $totalWaste = 0;
            $totalSelisih = 0;

            foreach ($request->sisa as $produkId => $fisik) {
                $produk = Produk::find($produkId);

                if (!$produk) {
                    continue;
                }

                $fisik = (int) $fisik;
                $sistem = (int) $produk->stok_cache;
                $selisih = $fisik - $sistem;

                // LANGKAH 1: kalau hitungan fisik beda dari catatan sistem,
                // catat selisihnya sebagai koreksi (sama seperti opname saat tutup shift).
                // Tanpa ini, roti yang hilang/ketemu tidak punya jejak sama sekali.
                if ($selisih !== 0) {
                    MutasiStok::create([
                        'produk_id' => $produk->id,
                        'tanggal_operasional' => $tanggal,
                        'waktu' => now(),
                        'tipe' => 'koreksi_opname',
                        'qty' => $selisih,
                        'karyawan_id' => Auth::id(),
                        'keterangan' => "Selisih tutup toko (sistem {$sistem}, fisik {$fisik})",
                    ]);

                    $totalSelisih += $selisih;
                }

                // LANGKAH 2: sisa fisik yang benar-benar ada dicatat sebagai waste
                if ($fisik > 0) {
                    MutasiStok::create([
                        'produk_id' => $produk->id,
                        'tanggal_operasional' => $tanggal,
                        'waktu' => now(),
                        'tipe' => 'waste_tutup',
                        'qty' => -$fisik,
                        'karyawan_id' => Auth::id(),
                        'keterangan' => 'Tutup toko harian',
                    ]);

                    $totalWaste += $fisik;
                }

                // Setelah dua langkah di atas, jumlah ledger = sistem + selisih - fisik = 0,
                // jadi stok_cache = 0 di sini sudah konsisten dengan riwayat mutasi.
                $produk->update(['stok_cache' => 0]);
            }

            TutupToko::create([
                'tanggal_operasional' => $tanggal,
                'waktu' => now(),
                'dilakukan_oleh' => Auth::id(),
                'total_waste' => $totalWaste,
            ]);

            return ['waste' => $totalWaste, 'selisih' => $totalSelisih];
        });

        $pesan = "Toko berhasil ditutup. Total waste: {$hasil['waste']} roti.";

        if ($hasil['selisih'] !== 0) {
            $tanda = $hasil['selisih'] > 0 ? '+' : '';
            $pesan .= " Selisih stok tercatat: {$tanda}{$hasil['selisih']} roti.";
        }

        return redirect()->route('admin.dashboard')->with('sukses', $pesan);
    }
}