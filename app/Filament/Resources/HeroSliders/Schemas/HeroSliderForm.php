<?php

namespace App\Filament\Resources\HeroSliders\Schemas;

use App\Models\HeroSlider;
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
                            ->integer()
                            ->minValue(1)
                            ->default(function (): int {
                                $usedOrders = HeroSlider::query()
                                    ->orderBy('sort_order')
                                    ->pluck('sort_order')
                                    ->map(fn ($order) => (int) $order)
                                    ->all();

                                $nextOrder = 1;

                                foreach ($usedOrders as $order) {
                                    if ($order === $nextOrder) {
                                        $nextOrder++;
                                        continue;
                                    }

                                    if ($order > $nextOrder) {
                                        break;
                                    }
                                }

                                return $nextOrder;
                            })
                            ->unique(ignoreRecord: true)
                            ->validationMessages([
                                'unique' => 'Nomor urutan ini sudah digunakan. Silakan gunakan nomor lain.',
                                'min' => 'Urutan minimal adalah 1.',
                            ])
                            ->maxWidth('xs')
                            ->required(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
