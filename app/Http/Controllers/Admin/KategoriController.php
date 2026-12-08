<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * Menyimpan kategori produk baru (Mendukung form biasa & AJAX Quick Add)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:50|unique:kategoris,nama',
            'urutan_tampil' => 'nullable|integer|min:1',
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.unique' => 'Nama kategori sudah digunakan.',
            'urutan_tampil.integer' => 'Urutan tampil harus berupa angka.',
        ]);

        $urutan = $request->filled('urutan_tampil') 
            ? $request->urutan_tampil 
            : ((Kategori::max('urutan_tampil') ?? 0) + 1);

        $kategori = Kategori::create([
            'nama' => $validated['nama'],
            'urutan_tampil' => $urutan,
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'sukses' => true,
                'pesan' => 'Kategori berhasil ditambahkan.',
                'kategori' => $kategori,
            ]);
        }

        return redirect()->back()->with('sukses', 'Kategori "' . $kategori->nama . '" berhasil ditambahkan.');
    }

    /**
     * Memperbarui nama dan urutan kategori
     */
    public function update(Request $request, Kategori $kategori)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:50|unique:kategoris,nama,' . $kategori->id,
            'urutan_tampil' => 'required|integer|min:1',
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.unique' => 'Nama kategori sudah digunakan.',
            'urutan_tampil.required' => 'Urutan tampil wajib diisi.',
            'urutan_tampil.integer' => 'Urutan tampil harus berupa angka.',
        ]);

        $kategori->update($validated);

        return redirect()->back()->with('sukses', 'Kategori "' . $kategori->nama . '" berhasil diperbarui.');
    }

    /**
     * Menghapus kategori (dilindungi: tidak bisa jika masih dipakai oleh produk)
     */
    public function destroy(Kategori $kategori)
    {
        $jumlahProduk = $kategori->produks()->count();

        if ($jumlahProduk > 0) {
            return redirect()->back()->with('error', 'Kategori "' . $kategori->nama . '" tidak dapat dihapus karena masih digunakan oleh ' . $jumlahProduk . ' produk roti. Ubah kategori produk tersebut terlebih dahulu.');
        }

        $nama = $kategori->nama;
        $kategori->delete();

        return redirect()->back()->with('sukses', 'Kategori "' . $nama . '" berhasil dihapus.');
    }
}
