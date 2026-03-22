<?php

namespace App\Providers;

use App\Models\Tenant;
use Filament\Facades\Filament;
use Illuminate\Support\ServiceProvider;
use Filament\Navigation\NavigationItem;

class FilamentServiceProvider extends ServiceProvider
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
        // Configure Filament with custom settings
        Filament::serving(function () {
            // Set up navigation based on user tenant
            if (auth()->check()) {
                $tenant = auth()->user()->tenant;

                if ($tenant) {
                    Filament::registerNavigationGroups([
                        'Content Management',
                        'Settings',
                    ]);

                    // Add custom navigation items
                    Filament::addNavigationItem(
                        NavigationItem::make('Dashboard')
                            ->url('/')
                            ->icon('heroicon-o-home')
                            ->isActiveWhen(fn () => request()->routeIs('filament.pages.dashboard'))
                    );
                }
            }

            // Register plugins
            // FilamentResourceGroups::plugin(),
        });
    }
}
