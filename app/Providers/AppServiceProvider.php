<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 1. Mematikan pesan peringatan Deprecated (PHP 8.5) di browser
        error_reporting(E_ALL & ~E_DEPRECATED);

        // 2. Memastikan panjang string database aman untuk MySQL/Laragon
        Schema::defaultStringLength(191);
    }
}