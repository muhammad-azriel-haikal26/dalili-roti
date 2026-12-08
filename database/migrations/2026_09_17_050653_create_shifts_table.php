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
    Schema::create('shifts', function (Blueprint $table) {
        $table->id();
        $table->foreignId('karyawan_id')->constrained('karyawans');
        $table->date('tanggal_operasional');
        $table->dateTime('jam_mulai');
        $table->dateTime('jam_selesai')->nullable();
        $table->decimal('modal_awal', 10, 2);
        $table->decimal('kas_akhir_fisik', 10, 2)->nullable();
        $table->decimal('kas_akhir_sistem', 10, 2)->nullable();
        $table->decimal('selisih_kas', 10, 2)->nullable();
        $table->enum('status', ['berlangsung', 'selesai'])->default('berlangsung');
        $table->foreignId('ditutup_oleh')->nullable()->constrained('karyawans');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shifts');
    }
};
