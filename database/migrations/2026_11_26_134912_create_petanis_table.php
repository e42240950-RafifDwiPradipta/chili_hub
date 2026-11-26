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
    Schema::create('petanis', function (Blueprint $table) {
        $table->id();
        $table->foreignId('poktan_id')->constrained('poktans')->cascadeOnDelete();
        $table->string('nama');
        $table->string('nomor_hp')->unique();
        $table->decimal('kuota_maksimal', 8, 2)->default(300.00);
        $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
        $table->string('pin'); // PIN 6 digit di-hash
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('petanis');
    }
};
