<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Perluas ENUM status pesanan online untuk mendukung tahapan Siap Diambil dan Sedang Dikirim
        DB::statement("ALTER TABLE pesanan_onlines MODIFY COLUMN status ENUM('menunggu', 'diproses', 'siap_diambil', 'dikirim', 'selesai', 'dibatalkan') NOT NULL DEFAULT 'menunggu'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE pesanan_onlines MODIFY COLUMN status ENUM('menunggu', 'diproses', 'selesai', 'dibatalkan') NOT NULL DEFAULT 'menunggu'");
    }
};
