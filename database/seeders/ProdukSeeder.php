<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;
use App\Models\Kategori;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $manis = Kategori::where('nama', 'Manis')->first()->id;
        $asin = Kategori::where('nama', 'Asin')->first()->id;
        $tawar = Kategori::where('nama', 'Tawar')->first()->id;

        $produks = [
            ['nama' => 'Roti Cokelat', 'kategori_id' => $manis],
            ['nama' => 'Roti Keju', 'kategori_id' => $asin],
            ['nama' => 'Roti Pandan', 'kategori_id' => $manis],
            ['nama' => 'Roti Tawar', 'kategori_id' => $tawar],
            ['nama' => 'Roti Abon', 'kategori_id' => $asin],
        ];

        foreach ($produks as $p) {
            Produk::create([
                'nama' => $p['nama'],
                'kategori_id' => $p['kategori_id'],
                'harga' => 5000,
                'stok_minimum' => 10,
                'kapasitas_etalase' => 30,
                'stok_cache' => 0,   // sengaja 0 dulu, nanti diisi lewat mutasi_stok, bukan langsung di sini
                'aktif' => true,
            ]);
        }
    }
}
