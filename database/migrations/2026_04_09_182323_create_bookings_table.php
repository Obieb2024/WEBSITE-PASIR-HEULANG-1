<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            // Menyambungkan data booking dengan siapa yang memesan (User)
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // Menyambungkan data booking dengan tempat apa yang dipesan (Room)
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();

            $table->date('tanggal_mulai'); // Tanggal check-in
            $table->date('tanggal_selesai'); // Tanggal check-out
            $table->integer('jumlah_orang');
            $table->integer('total_harga'); // Total yang harus ditransfer
            $table->string('bukti_pembayaran')->nullable(); // Foto struk transfer

            // Status pesanan (Awalnya pasti 'menunggu' ACC Admin)
            $table->enum('status', ['menunggu', 'di_acc', 'ditolak'])->default('menunggu');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
