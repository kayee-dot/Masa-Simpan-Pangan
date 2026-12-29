<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lots', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang');
            $table->string('kode_lot')->unique();
            $table->date('tanggal_masuk');
            $table->date('tanggal_kedaluwarsa');
            $table->integer('jumlah_awal');
            $table->integer('stok_tersisa');
            $table->string('satuan')->default('pcs');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lots');
    }
};