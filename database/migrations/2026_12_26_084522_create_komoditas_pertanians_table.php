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
        Schema::create('komoditas_pertanians', function (Blueprint $table) {
            $table->id();
            $table->string('nama_komoditas');
            $table->string('kelompok_tani');
            $table->decimal('stok_kg', total: 12, places: 2);
            $table->decimal('harga_per_kg', total: 12, places: 2);
            $table->unsignedInteger('sisa_hari_simpan');
            $table->date('tanggal_panen');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('komoditas_pertanians');
    }
};
