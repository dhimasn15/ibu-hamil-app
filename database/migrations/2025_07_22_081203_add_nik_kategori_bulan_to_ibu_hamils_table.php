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
        Schema::table('ibu_hamils', function (Blueprint $table) {
    $table->string('nik')->after('nama');
    $table->enum('kategori', ['ibu_hamil', 'menyusui'])->after('nik');
    $table->integer('bulan_kandungan')->nullable()->after('kategori');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ibu_hamils', function (Blueprint $table) {
            //
        });
    }
};
