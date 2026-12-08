<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Menambahkan 'pembatalan' ke enum tipe mutasi stok
        DB::statement("ALTER TABLE mutasi_stoks MODIFY COLUMN tipe ENUM(
            'stok_awal', 'restock', 'penjualan', 'rusak',
            'koreksi_opname', 'waste_tutup', 'pembatalan'
        ) NOT NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE mutasi_stoks MODIFY COLUMN tipe ENUM(
            'stok_awal', 'restock', 'penjualan', 'rusak',
            'koreksi_opname', 'waste_tutup'
        ) NOT NULL");
    }
};