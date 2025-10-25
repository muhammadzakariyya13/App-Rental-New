<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Akun;

class AkunSeeder extends Seeder
{
    public function run(): void
    {
        // Buat user login dulu
        $user = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
        ]);

        // Buat record di tabel akun yang terhubung dengan user
        Akun::create([
            'user_id'  => $user->id,
            'username' => 'admin123',
            'password' => Hash::make('password123'),
            'email'    => 'admin@example.com',
            'phone'    => '081234567890',
        ]);
    }
}
