<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturans', function (Blueprint $table) {
            $table->id();
            $table->string('kunci')->unique();
            $table->text('nilai')->nullable();
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });

        // Masukkan nilai default ongkir flat Rp 7.000
        DB::table('pengaturans')->insert([
            'kunci' => 'ongkir_flat',
            'nilai' => '7000',
            'keterangan' => 'Tarif ongkir flat untuk pesanan online delivery (COD)',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturans');
    }
};