<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('akun', function (Illuminate\Database\Schema\Blueprint $table) {
            $table->foreignId('user_id')->nullable()
                ->constrained('users','id')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('akun', function (Illuminate\Database\Schema\Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
