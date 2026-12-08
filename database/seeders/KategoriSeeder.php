<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
       public function run(): void
    {
        Kategori::create(['nama' => 'Manis', 'urutan_tampil' => 1]);
        Kategori::create(['nama' => 'Asin', 'urutan_tampil' => 2]);
        Kategori::create(['nama' => 'Tawar', 'urutan_tampil' => 3]);
        Kategori::create(['nama' => 'Kue', 'urutan_tampil' => 4]);
    }
}
