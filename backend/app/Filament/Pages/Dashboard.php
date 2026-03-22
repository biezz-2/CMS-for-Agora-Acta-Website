<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class Dashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static string $view = 'filament.pages.dashboard';

    /**
     * Get the current tenant stats.
     */
    public function getStats(): array
    {
        $tenant = auth()->user()->tenant;

        return [
            'members' => $tenant->organizationMembers()->count(),
            'programs' => $tenant->programs()->count(),
            'gallery' => $tenant->galleryItems()->count(),
            'locations' => $tenant->globeLocations()->count(),
        ];
    }
}
