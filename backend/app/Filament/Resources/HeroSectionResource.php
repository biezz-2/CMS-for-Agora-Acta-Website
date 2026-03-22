<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HeroSectionResource\Pages;
use App\Models\HeroSection;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HeroSectionResource extends Resource
{
    protected static ?string $model = HeroSection::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?string $navigationGroup = 'Content Management';

    protected static ?int $navigationSort = 2;

    public static function getLabel(): string
    {
        return 'Hero Section';
    }

    public static function getPluralLabel(): string
    {
        return 'Hero Sections';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Content')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Welcome to Our Organization'),
                        Forms\Components\Textarea::make('subtitle')
                            ->rows(3)
                            ->placeholder('Brief description about your organization'),
                        Forms\Components\TextInput::make('cta_text')
                            ->default('Learn More')
                            ->maxLength(100),
                        Forms\Components\TextInput::make('cta_link')
                            ->default('#about')
                            ->url(),
                    ])->columns(2),

                Forms\Components\Section::make('Background')
                    ->schema([
                        Forms\Components\Select::make('background_type')
                            ->options([
                                'image' => 'Image',
                                'video' => 'Video URL',
                            ])
                            ->default('image')
                            ->reactive(),
                        Forms\Components\FileUpload::make('background_path')
                            ->directory('hero')
                            ->image()
                            ->visible(fn (Forms\Get $get) => $get('background_type') === 'image'),
                        Forms\Components\TextInput::make('video_url')
                            ->url()
                            ->placeholder('https://youtube.com/...')
                            ->visible(fn (Forms\Get $get) => $get('background_type') === 'video'),
                    ]),

                Forms\Components\Toggle::make('is_active')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->limit(30),
                Tables\Columns\ImageColumn::make('background_path')
                    ->square(),
                Tables\Columns\ToggleColumn::make('is_active'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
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
            'index' => Pages\ListHeroSections::route('/'),
            'create' => Pages\CreateHeroSection::route('/create'),
            'edit' => Pages\EditHeroSection::route('/{record}/edit'),
        ];
    }
}
