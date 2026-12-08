<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MutasiStok;
use App\Models\Produk;
use App\Models\Karyawan;
use Carbon\Carbon;

class MutasiStokSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Karyawan::where('role', 'admin')->first();
        $produks = Produk::all();

        foreach ($produks as $produk) {
            MutasiStok::create([
                'produk_id' => $produk->id,
                'tanggal_operasional' => Carbon::today(),
                'waktu' => now(),
                'tipe' => 'stok_awal',
                'qty' => 30,
                'karyawan_id' => $admin->id,
                'keterangan' => 'Seeder — stok awal dummy',
            ]);

            $produk->increment('stok_cache', 30);
        }
    }
}
