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
    Schema::create('alokasi_penjualans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('setoran_id')->constrained('setorans')->cascadeOnDelete();
        $table->foreignId('penjualan_id')->constrained('penjualans')->cascadeOnDelete();
        $table->decimal('berat_dialokasikan_kg', 8, 2);
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alokasi_penjualans');
    }
};
