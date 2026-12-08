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
    Schema::table('transaksis', function (Blueprint $table) {
        $table->decimal('uang_diterima', 10, 2)->nullable()->after('total');
        $table->decimal('kembalian', 10, 2)->nullable()->after('uang_diterima');
    });
    }

    public function down(): void
    {
    Schema::table('transaksis', function (Blueprint $table) {
        $table->dropColumn(['uang_diterima', 'kembalian']);
    });
    }
};
