<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah 'menunggu_void' ke ENUM status pesanan online
        DB::statement("ALTER TABLE pesanan_onlines MODIFY COLUMN status ENUM('menunggu', 'diproses', 'siap_diambil', 'dikirim', 'selesai', 'menunggu_void', 'dibatalkan') NOT NULL DEFAULT 'menunggu'");

        // 2. Tambah kolom status_sebelum_void untuk menyimpan status awal jika permohonan void ditolak Admin
        Schema::table('pesanan_onlines', function (Blueprint $table) {
            $table->string('status_sebelum_void', 30)->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('pesanan_onlines', function (Blueprint $table) {
            $table->dropColumn('status_sebelum_void');
        });

        DB::statement("ALTER TABLE pesanan_onlines MODIFY COLUMN status ENUM('menunggu', 'diproses', 'siap_diambil', 'dikirim', 'selesai', 'dibatalkan') NOT NULL DEFAULT 'menunggu'");
    }
};
