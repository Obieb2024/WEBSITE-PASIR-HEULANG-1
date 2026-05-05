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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kamar'); // Contoh: Tenda Reguler, Villa Pasir
            $table->enum('tipe', ['camping', 'penginapan']); // Kategori
            $table->integer('kapasitas'); // Jumlah maksimal orang
            $table->integer('harga'); // Harga per malam
            $table->text('deskripsi'); // Penjelasan fasilitas
            $table->string('gambar')->nullable(); // Untuk menyimpan foto penginapan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
