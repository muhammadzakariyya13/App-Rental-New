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
        Schema::create('properti', function (Blueprint $table) {
            $table->id('id_properti');
            $table->string('nama');
            $table->unsignedBigInteger('harga');     // harga per hari/bulan (sesuaikan)
            $table->string('foto')->nullable();      // path/URL
            $table->text('deskripsi')->nullable();
            $table->enum('status', ['tersedia','tidak_tersedia'])->default('tersedia');
            $table->timestamps();
     });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('propertis');
    }
};
