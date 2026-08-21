<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Use Bootstrap-styled pagination links instead of Laravel's default
        // Tailwind-based SVG arrows (which render oversized without Tailwind CSS installed).
        Paginator::useBootstrapFive();
    }
}
