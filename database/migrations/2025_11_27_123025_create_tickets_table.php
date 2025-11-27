<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

          
            $table->foreignId('train_id')->constrained('trains')->onDelete('cascade');

    
            $table->string('nik');
            $table->string('nama_penumpang');
            $table->string('no_hp');

            $table->date('tanggal_berangkat');
            $table->integer('jumlah_tiket');
            $table->integer('total_harga');
            $table->enum('metode_bayar', ['bank', 'e-wallet']);
            $table->string('no_rek');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
