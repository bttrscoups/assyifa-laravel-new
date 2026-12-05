<?php

namespace App\Providers;

use App\Models\KontakLokasi;
use Illuminate\Support\Facades\View;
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
        // Kontak dari admin dipakai di layout publik (tombol WhatsApp melayang di semua halaman).
        View::composer('layouts.site', function ($view) {
            $view->with('kontak', $view->getData()['kontak'] ?? KontakLokasi::query()->first());
        });
    }
}
