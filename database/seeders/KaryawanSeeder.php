<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Karyawan;
use Illuminate\Support\Facades\Hash;

class KaryawanSeeder extends Seeder
{
    public function run(): void
    {
        Karyawan::create([
            'nama' => 'Admin Toko',
            'username' => 'admin',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'aktif' => true,
        ]);

        $kasirs = ['Siti', 'Budi', 'Rina'];

        foreach ($kasirs as $i => $nama) {
            Karyawan::create([
                'nama' => $nama,
                'username' => 'kasir' . ($i + 1),
                'password' => Hash::make('password123'),
                'role' => 'kasir',
                'aktif' => true,
            ]);
        }
    }
}
