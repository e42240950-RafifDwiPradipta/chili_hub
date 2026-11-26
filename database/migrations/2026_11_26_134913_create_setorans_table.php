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
    Schema::create('setorans', function (Blueprint $table) {
        $table->id();
        $table->string('kode_resi')->unique();
        $table->foreignId('petani_id')->constrained('petanis')->cascadeOnDelete();
        $table->date('tanggal');
        $table->decimal('berat_kg', 8, 2);
        $table->decimal('sisa_berat_fifo', 8, 2); // Untuk pelacakan alokasi FIFO
        $table->decimal('susut_sortasi_persen', 5, 2)->default(0);
        $table->decimal('harga_beli_per_kg', 12, 2);
        $table->decimal('total_bayar', 14, 2);
        $table->enum('status_bayar', ['belum', 'diproses', 'sudah_dibayar'])->default('belum');
        $table->text('catatan')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('setorans');
    }
};
