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
    Schema::create('poktans', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->string('desa');
        $table->string('kecamatan');
        $table->string('ketua');
        $table->string('lokasi_titik_kumpul')->nullable();
        $table->string('jadwal_setoran')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('poktans');
    }
};
