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
    Schema::create('harga_harians', function (Blueprint $table) {
        $table->id();
        $table->date('tanggal')->unique();
        $table->decimal('harga_jual', 12, 2);
        $table->decimal('harga_beli', 12, 2);
        // Parameter dikunci pada saat input agar riwayat tidak berubah
        $table->decimal('harga_dasar_dipakai', 12, 2);
        $table->decimal('faktor_dipakai', 5, 2);
        $table->decimal('biaya_tetap_dipakai', 12, 2);
        $table->foreignId('diinput_oleh')->nullable()->constrained('users')->nullOnDelete();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('harga_harians');
    }
};
