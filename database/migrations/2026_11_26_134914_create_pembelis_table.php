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
    Schema::create('pembelis', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->enum('jenis', ['pedagang_pasar', 'grosir']);
        $table->boolean('pembeli_tetap')->default(false);
        $table->string('nomor_hp');
        $table->integer('tempo_hari')->default(7);
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembelis');
    }
};
