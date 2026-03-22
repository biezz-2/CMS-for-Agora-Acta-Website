<?php

namespace App\Filament\Resources\GlobeLocationResource\Pages;

use App\Filament\Resources\GlobeLocationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGlobeLocations extends ListRecords
{
    protected static string $resource = GlobeLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
