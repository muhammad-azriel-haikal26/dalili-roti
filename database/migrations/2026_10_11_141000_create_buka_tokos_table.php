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
        Schema::create('buka_tokos', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_operasional')->unique(); // 1 hari hanya 1 kali buka operasional
            $table->timestamp('waktu')->useCurrent();
            $table->foreignId('dibuka_oleh')->constrained('karyawans');
            $table->string('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buka_tokos');
    }
};
