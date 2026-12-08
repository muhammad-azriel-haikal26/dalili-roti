<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\PermintaanRestock;
use App\Models\MutasiStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; 

class StokController extends Controller
{
    public function index()
    {
        
        // Otomatis bersihkan notifikasi gantung jika produknya
        // sudah di-restock (stoknya saat ini sudah berada di atas batas minimum)
        PermintaanRestock::where('status', 'menunggu')
            ->whereHas('produk', function ($q) {
                $q->whereColumn('stok_cache', '>', 'stok_minimum');
            })
            ->update([
                'status' => 'selesai',
                'waktu_selesai' => now(),
            ]);
       

        $notifikasi = PermintaanRestock::with('produk')
            ->where('status', 'menunggu')
            ->orderBy('waktu_notif')
            ->get();

        $produks = Produk::where('aktif', true)->orderBy('nama')->get();

        return view('admin.stok.index', [
            'notifikasi' => $notifikasi,
            'produks' => $produks,
        ]);
    }

    public function tambahForm(Produk $produk, Request $request)
    {
        // Otomatis deteksi notifikasi aktif untuk produk ini
        // meskipun admin masuk lewat tombol tabel bawah (tanpa query string ?notifikasi=)
        $notifikasiId = $request->query('notifikasi')
            ?? PermintaanRestock::where('produk_id', $produk->id)
                ->where('status', 'menunggu')
                ->value('id');
        

        return view('admin.stok.tambah', [
            'produk' => $produk,
            'notifikasiId' => $notifikasiId,
        ]);
    }

    public function tambahStore(Request $request, Produk $produk)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        // Bungkus dalam DB Transaction agar mutasi & status notifikasi sinkron
        DB::transaction(function () use ($request, $produk) {
            MutasiStok::create([
                'produk_id' => $produk->id,
                'tanggal_operasional' => today(),
                'waktu' => now(),
                'tipe' => 'restock',
                'qty' => $request->jumlah,
                'karyawan_id' => Auth::id(),
                'keterangan' => 'Input stok dari admin',
            ]);

            $produk->increment('stok_cache', $request->jumlah);

            // buat restock, di mana pun aman
            PermintaanRestock::where('produk_id', $produk->id)
                ->where('status', 'menunggu')
                ->update([
                    'status' => 'selesai',
                    'diproses_oleh' => Auth::id(),
                    'waktu_selesai' => now(),
                ]);
        });
       

        return redirect()->route('admin.stok.index')->with('sukses', 'Stok berhasil ditambahkan.');
    }

    /**
     * Restock Otomatis Semua Produk Aktif ke Kapasitas Etalase (Default 30 Pcs)
     */
    public function restockOtomatis()
    {
        $produks = Produk::where('aktif', true)->get();

        $hasil = DB::transaction(function () use ($produks) {
            $totalProdukDiupdate = 0;
            $totalRotiDitambah = 0;

            foreach ($produks as $produk) {
                $kapasitas = $produk->kapasitas_etalase ?: 30;
                $stokSaatIni = (int) $produk->stok_cache;

                // Hitung kekurangan stok untuk mencapai kapasitas etalase
                $butuhTambah = max(0, $kapasitas - $stokSaatIni);

                if ($butuhTambah > 0) {
                    // 1. Catat di mutasi stok
                    MutasiStok::create([
                        'produk_id' => $produk->id,
                        'tanggal_operasional' => today(),
                        'waktu' => now(),
                        'tipe' => 'restock',
                        'qty' => $butuhTambah,
                        'karyawan_id' => Auth::id(),
                        'keterangan' => "Restock otomatis ke kapasitas etalase ({$kapasitas} pcs)",
                    ]);

                    // 2. Tambah stok cache produk
                    $produk->increment('stok_cache', $butuhTambah);

                    // 3. Selesaikan permintaan restock jika ada yang menunggu
                    PermintaanRestock::where('produk_id', $produk->id)
                        ->where('status', 'menunggu')
                        ->update([
                            'status' => 'selesai',
                            'diproses_oleh' => Auth::id(),
                            'waktu_selesai' => now(),
                        ]);

                    $totalProdukDiupdate++;
                    $totalRotiDitambah += $butuhTambah;
                }
            }

            return [
                'totalProduk' => $totalProdukDiupdate,
                'totalRoti' => $totalRotiDitambah,
            ];
        });

        if ($hasil['totalRoti'] > 0) {
            return redirect()->route('admin.stok.index')->with(
                'sukses',
                "Berhasil! Sebanyak {$hasil['totalRoti']} roti ditambahkan untuk {$hasil['totalProduk']} varian produk hingga kapasitas etalase (30 pcs)."
            );
        }

        return redirect()->route('admin.stok.index')->with(
            'sukses',
            'Semua etalase produk sudah penuh (minimal 30 pcs). Tidak ada stok yang perlu ditambahkan.'
        );
    }
}