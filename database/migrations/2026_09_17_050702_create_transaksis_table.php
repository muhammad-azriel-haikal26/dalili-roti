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
    Schema::create('transaksis', function (Blueprint $table) {
        $table->id();
        $table->string('no_struk', 30)->unique();
        $table->foreignId('shift_id')->constrained('shifts');
        $table->foreignId('karyawan_id')->constrained('karyawans');
        $table->timestamp('waktu')->useCurrent();
        $table->date('tanggal_operasional');
        $table->decimal('total', 10, 2);
        $table->enum('metode_bayar', ['cash', 'qris']);
        $table->enum('status_bayar', ['pending', 'sukses', 'gagal'])->default('sukses');
        $table->string('referensi_bayar', 100)->nullable();
        $table->timestamp('waktu_konfirmasi')->nullable();
        $table->enum('status', ['normal', 'dibatalkan'])->default('normal');
        $table->foreignId('dibatalkan_oleh')->nullable()->constrained('karyawans');
        $table->string('alasan_pembatalan')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
