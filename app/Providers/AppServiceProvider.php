<?php

namespace App\Providers;

use App\Models\Kontrak;
use App\Observers\KontrakObserver;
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
        Kontrak::observe(KontrakObserver::class);
    }
}
