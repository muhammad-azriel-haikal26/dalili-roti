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
    Schema::table('mutasi_stoks', function (Blueprint $table) {
        $table->foreign('opname_id')->references('id')->on('opnames');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    Schema::table('mutasi_stoks', function (Blueprint $table) {
        $table->dropForeign(['opname_id']);
    });
    }
};
