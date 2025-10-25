<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /** arahkan setelah login/registrasi */
    public const HOME = '/dashboard';   // ← pastikan baris ini ADA

    public function boot(): void
    {
        // default bawaan laravel di sini...
    }
}
