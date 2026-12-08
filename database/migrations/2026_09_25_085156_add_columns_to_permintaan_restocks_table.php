<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
    Schema::table('permintaan_restocks', function (Blueprint $table) {
        $table->foreignId('produk_id')->after('id')->constrained('produks');
        $table->date('tanggal_operasional')->after('produk_id');
        $table->integer('stok_saat_notif')->after('tanggal_operasional');
        $table->enum('status', ['menunggu', 'diproses', 'selesai'])->default('menunggu')->after('stok_saat_notif');
        $table->timestamp('waktu_notif')->useCurrent()->after('status');
        $table->foreignId('diproses_oleh')->nullable()->after('waktu_notif')->constrained('karyawans');
        $table->timestamp('waktu_selesai')->nullable()->after('diproses_oleh');
    });
    }

    public function down(): void
    {
    Schema::table('permintaan_restocks', function (Blueprint $table) {
        $table->dropForeign(['produk_id']);
        $table->dropForeign(['diproses_oleh']);
        $table->dropColumn(['produk_id', 'tanggal_operasional', 'stok_saat_notif', 'status', 'waktu_notif', 'diproses_oleh', 'waktu_selesai']);
    });
    }
};
