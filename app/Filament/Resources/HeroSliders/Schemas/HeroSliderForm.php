<?php

namespace App\Filament\Resources\HeroSliders\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class HeroSliderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image_path')
                    ->label('Foto Slider')
                    ->image()
                    ->disk('public')
                    ->directory('hero-sliders')
                    ->visibility('public')
                    ->imageEditor()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->columnSpanFull(),

                Grid::make([
                    'default' => 2,
                    'sm' => 2,
                ])
                    ->schema([
                        Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->default(true)
                            ->inline(false),

                        TextInput::make('sort_order')
                            ->label('Urutan')
                            ->numeric()
                            ->default(0)
                            ->maxWidth('xs')
                            ->required(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}