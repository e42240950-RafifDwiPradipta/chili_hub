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
    Schema::create('penjualans', function (Blueprint $table) {
        $table->id();
        $table->string('kode_invoice')->unique();
        $table->foreignId('pembeli_id')->constrained('pembelis')->cascadeOnDelete();
        $table->date('tanggal');
        $table->decimal('berat_kg', 8, 2);
        $table->decimal('harga_jual_per_kg', 12, 2);
        $table->decimal('total_tagihan', 14, 2);
        $table->date('jatuh_tempo');
        $table->enum('status_bayar', ['belum_lunas', 'lunas'])->default('belum_lunas');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};
