<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alats', function (Blueprint $table) {
            $table->id();
            $table->string('nama_alat'); // Contoh: Tenda Dome, Matras, Kompor
            $table->integer('stok'); // Jumlah barang yang tersedia
            $table->integer('harga'); // Harga sewa
            $table->text('deskripsi'); // Penjelasan barang
            $table->string('gambar')->nullable(); // Foto alat
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alats');
    }
};
