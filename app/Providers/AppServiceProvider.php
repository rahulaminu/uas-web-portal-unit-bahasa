<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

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
        // URL aset root-relative, agar tidak bergantung pada APP_URL yang bisa salah isi.
        Vite::createAssetPathsUsing(fn (string $path) => '/'.ltrim($path, '/'));
    }
}
