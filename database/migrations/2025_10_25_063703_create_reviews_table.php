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
        Schema::create('review', function (Blueprint $table) {
            $table->id('id_review');
            $table->foreignId('id_akun')->constrained('akun','id_akun')->cascadeOnDelete();
            $table->foreignId('id_properti')->constrained('properti','id_properti')->cascadeOnDelete();

            $table->unsignedTinyInteger('rating');  // 1..5
            $table->text('komentar')->nullable();
            $table->date('tanggal');

            $table->timestamps();

            $table->unique(['id_akun','id_properti']); // optional: 1 akun 1 review per properti
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
