<?php

namespace App\Providers;

use App\Services\TenantService;
use App\Services\ContentService;
use App\Services\GeminiService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register services as singletons
        $this->app->singleton(TenantService::class, function ($app) {
            return new TenantService();
        });

        $this->app->singleton(ContentService::class, function ($app) {
            return new ContentService();
        });

        $this->app->singleton(GeminiService::class, function ($app) {
            return new GeminiService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
