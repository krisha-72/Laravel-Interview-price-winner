<?php

namespace App\Providers;

use App\Models\Prize;
use App\Observers\PrizeObserver;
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
        // Register Prize observer
        Prize::observe(PrizeObserver::class);
    }
}
