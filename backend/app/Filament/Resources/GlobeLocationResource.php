<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GlobeLocationResource\Pages;
use App\Models\GlobeLocation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GlobeLocationResource extends Resource
{
    protected static ?string $model = GlobeLocation::class;

    protected static ?string $navigationIcon = 'heroicon-o-globe-alt';

    protected static ?string $navigationGroup = 'Content Management';

    protected static ?int $navigationSort = 7;

    public static function getLabel(): string
    {
        return 'Globe Locations';
    }

    public static function getPluralLabel(): string
    {
        return 'Globe Locations';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Location Info')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Location name'),
                        Forms\Components\TextInput::make('description')
                            ->maxLength(255)
                            ->placeholder('Brief description'),
                    ]),

                Forms\Components\Section::make('Coordinates')
                    ->description('Enter latitude and longitude. You can use Google Maps to find coordinates.')
                    ->schema([
                        Forms\Components\TextInput::make('latitude')
                            ->required()
                            ->numeric()
                            ->step(0.0000001)
                            ->between(-90, 90)
                            ->placeholder('e.g., -6.208763'),
                        Forms\Components\TextInput::make('longitude')
                            ->required()
                            ->numeric()
                            ->step(0.0000001)
                            ->between(-180, 180)
                            ->placeholder('e.g., 106.845599'),
                    ])->columns(2),

                Forms\Components\Section::make('Settings')
                    ->schema([
                        Forms\Components\Toggle::make('is_active')
                            ->default(true),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('latitude')
                    ->label('Lat')
                    ->sortable(),
                Tables\Columns\TextColumn::make('longitude')
                    ->label('Lng')
                    ->sortable(),
                Tables\Columns\TextColumn::make('description')
                    ->limit(30),
                Tables\Columns\ToggleColumn::make('is_active'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('is_active')
                    ->options([
                        '1' => 'Active',
                        '0' => 'Inactive',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGlobeLocations::route('/'),
            'create' => Pages\CreateGlobeLocation::route('/create'),
            'edit' => Pages\EditGlobeLocation::route('/{record}/edit'),
        ];
    }
}
