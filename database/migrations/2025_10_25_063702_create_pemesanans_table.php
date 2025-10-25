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
        Schema::create('kontrak', function (Blueprint $table) {
            $table->id('id_kontrak');
            $table->foreignId('id_pemesanan')->unique()
                ->constrained('pemesanan','id_pemesanan')->cascadeOnDelete();
            $table->foreignId('id_properti')
                ->constrained('properti','id_properti')->cascadeOnDelete();

            $table->unsignedBigInteger('harga_sewa');  // harga final di kontrak
            $table->date('tgl_mulai_sewa');
            $table->date('tgl_akhir_sewa');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanans');
    }
};
