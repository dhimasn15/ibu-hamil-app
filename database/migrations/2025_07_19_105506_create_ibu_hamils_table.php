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
        Schema::create('ibu_hamils', function (Blueprint $table) {
    $table->id();
    $table->string('nama');
    $table->string('pas_foto')->nullable();
    $table->integer('umur');
    $table->text('alamat');
    $table->decimal('latitude', 10, 8);
    $table->decimal('longitude', 11, 8);
    $table->enum('riwayat_kematian', [
        'tidak_ada',
        'keguguran',
        'bayi_meninggal_3bulan',
        'bayi_meninggal_1tahun'
    ])->default('tidak_ada');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ibu_hamils');
    }
};
