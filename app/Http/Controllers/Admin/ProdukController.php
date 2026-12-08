<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\MutasiStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::with('kategori')
            ->withCount(['transaksiDetails', 'pesananOnlineDetails'])
            ->orderBy('nama');

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        $produks = $query->get();
        $kategoris = Kategori::withCount('produks')->orderBy('urutan_tampil')->get();

        return view('admin.produk.index', [
            'produks' => $produks,
            'kategoris' => $kategoris,
            'kategoriTerpilih' => $request->kategori,
        ]);
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('urutan_tampil')->get();

        return view('admin.produk.create', [
            'kategoris' => $kategoris,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'kategori_id' => 'nullable|exists:kategoris,id',
            'harga' => 'required|numeric|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'kapasitas_etalase' => 'required|integer|min:0',
            'stok_awal' => 'required|integer|min:0',
            'foto' => 'nullable|image|max:2048',
        ]);

        $fotoUrl = null;
        if ($request->hasFile('foto')) {
            $fotoUrl = Storage::url($request->file('foto')->store('produk', 'public'));
        }

        $produk = Produk::create([
            'nama' => $request->nama,
            'kategori_id' => $request->kategori_id,
            'harga' => $request->harga,
            'foto_url' => $fotoUrl,
            'stok_minimum' => $request->stok_minimum,
            'kapasitas_etalase' => $request->kapasitas_etalase,
            'stok_cache' => 0,
            'aktif' => true,
        ]);

        // stok awal dicatat lewat mutasi, bukan langsung ditulis ke stok_cache —
        // konsisten dengan prinsip yang di pakai pakai sejak awal
        if ($request->stok_awal > 0) {
            MutasiStok::create([
                'produk_id' => $produk->id,
                'tanggal_operasional' => today(),
                'waktu' => now(),
                'tipe' => 'stok_awal',
                'qty' => $request->stok_awal,
                'karyawan_id' => Auth::id(),
                'keterangan' => 'Produk baru ditambahkan',
            ]);

            $produk->update(['stok_cache' => $request->stok_awal]);
        }

        return redirect()->route('admin.produk.index')->with('sukses', 'Produk berhasil ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        $kategoris = Kategori::orderBy('urutan_tampil')->get();

        return view('admin.produk.edit', [
            'produk' => $produk,
            'kategoris' => $kategoris,
        ]);
    }

    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'kategori_id' => 'nullable|exists:kategoris,id',
            'harga' => 'required|numeric|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'kapasitas_etalase' => 'required|integer|min:0',
            'foto' => 'nullable|image|max:2048',
        ]);

        $fotoUrl = $produk->foto_url;
        if ($request->hasFile('foto')) {
            $fotoUrl = Storage::url($request->file('foto')->store('produk', 'public'));
        }

        $produk->update([
            'nama' => $request->nama,
            'kategori_id' => $request->kategori_id,
            'harga' => $request->harga,
            'foto_url' => $fotoUrl,
            'stok_minimum' => $request->stok_minimum,
            'kapasitas_etalase' => $request->kapasitas_etalase,
        ]);

        return redirect()->route('admin.produk.index')->with('sukses', 'Produk berhasil diperbarui.');
    }

    public function nonaktifkan(Produk $produk)
    {
        $produk->update(['aktif' => false]);
        return redirect()->route('admin.produk.index')->with('sukses', 'Produk dinonaktifkan.');
    }

    public function aktifkan(Produk $produk)
    {
        $produk->update(['aktif' => true]);
        return redirect()->route('admin.produk.index')->with('sukses', 'Produk diaktifkan kembali.');
    }

    public function destroy(Produk $produk)
    {
        // 1. Cek riwayat penjualan kasir meja & pesanan online
        $jumlahTransaksi = $produk->transaksiDetails()->count() + $produk->pesananOnlineDetails()->count();

        if ($jumlahTransaksi > 0) {
            return redirect()->route('admin.produk.index')->with('error', 'Produk "' . $produk->nama . '" tidak dapat dihapus permanen karena sudah tercatat dalam riwayat penjualan (' . $jumlahTransaksi . ' transaksi). Silakan gunakan tombol Nonaktifkan agar tidak muncul di etalase toko.');
        }

        // 2. Jika belum ada transaksi penjualan (produk baru/salah input), bersihkan data relasi stok & file
        $produk->mutasiStoks()->delete();
        \App\Models\PermintaanRestock::where('produk_id', $produk->id)->delete();
        \App\Models\OpnameDetail::where('produk_id', $produk->id)->delete();

        // 3. Hapus foto dari storage jika ada
        if ($produk->foto_url && str_contains($produk->foto_url, '/storage/')) {
            $path = str_replace('/storage/', '', $produk->foto_url);
            Storage::disk('public')->delete($path);
        }

        $nama = $produk->nama;
        $produk->delete();

        return redirect()->route('admin.produk.index')->with('sukses', 'Produk "' . $nama . '" berhasil dihapus permanen.');
    }
}
