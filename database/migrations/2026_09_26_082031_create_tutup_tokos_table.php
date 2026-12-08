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
    Schema::create('tutup_tokos', function (Blueprint $table) {
        $table->id();
        $table->date('tanggal_operasional')->unique(); // satu hari cuma boleh sekali tutup toko
        $table->timestamp('waktu')->useCurrent();
        $table->foreignId('dilakukan_oleh')->constrained('karyawans');
        $table->integer('total_waste')->default(0); // total semua roti yang jadi waste hari itu
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tutup_tokos');
    }
};
