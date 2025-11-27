<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trains', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kereta')->unique();
            $table->string('nama_kereta');
            $table->string('rute'); // contoh: Malang - Surabaya
            $table->string('kelas'); // Ekonomi, Bisnis, Eksekutif
            $table->integer('harga');
            $table->integer('jumlah_kursi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trains');
    }
};
