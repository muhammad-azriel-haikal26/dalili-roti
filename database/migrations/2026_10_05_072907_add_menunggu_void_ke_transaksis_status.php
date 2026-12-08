<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Menambahkan 'menunggu_void' ke enum status tabel transaksis
        DB::statement("ALTER TABLE transaksis MODIFY COLUMN status ENUM(
            'normal', 'menunggu_void', 'dibatalkan'
        ) NOT NULL DEFAULT 'normal'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE transaksis MODIFY COLUMN status ENUM(
            'normal', 'dibatalkan'
        ) NOT NULL DEFAULT 'normal'");
    }
};