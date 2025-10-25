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
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id('id_pemesanan');
            $table->foreignId('id_akun')->constrained('akun','id_akun')->cascadeOnDelete();
            $table->foreignId('id_properti')->constrained('properti','id_properti')->cascadeOnDelete();

            $table->date('tanggal_pemesanan');
            $table->enum('status_pembayaran', ['belum_bayar','terbayar','gagal'])->default('belum_bayar');
            $table->string('metode_pembayaran')->nullable();  // e.g. transfer, e-wallet
            $table->enum('status_pemesanan', ['baru','diproses','selesai','batal'])->default('baru');
            $table->unsignedInteger('lama_sewa'); // dalam hari/bulan → sesuaikan kebijakanmu

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kontraks');
    }
};
