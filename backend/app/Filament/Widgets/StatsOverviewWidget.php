<?php

namespace App\Filament\Widgets;

use App\Models\OrganizationMember;
use App\Models\Program;
use App\Models\GalleryItem;
use App\Models\GlobeLocation;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $tenant = auth()->user()->tenant;

        return [
            Stat::make('Members', $tenant->organizationMembers()->count())
                ->description('Organization members')
                ->icon('heroicon-o-user-group'),

            Stat::make('Programs', $tenant->programs()->count())
                ->description('Active programs')
                ->icon('heroicon-o-document-check'),

            Stat::make('Gallery', $tenant->galleryItems()->count())
                ->description('Gallery items')
                ->icon('heroicon-o-photo'),

            Stat::make('Locations', $tenant->globeLocations()->count())
                ->description('Globe markers')
                ->icon('heroicon-o-globe-alt'),
        ];
    }
}
