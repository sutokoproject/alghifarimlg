<?php

namespace App\Filament\Resources\HeroSliders\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class HeroSlidersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('No.')
                    ->rowIndex()
                    ->visibleFrom('md')
                    ->extraAttributes(['class' => 'py-4']),

                ImageColumn::make('image_path')
                    ->label('Foto')
                    ->disk('public')
                    ->imageHeight(48)
                    ->imageWidth(84)
                    ->extraImgAttributes([
                        'class' => 'w-[76px] h-[44px] sm:w-[130px] sm:h-[75px] object-cover rounded-md max-w-none',
                    ])
                    ->extraAttributes([
                        'class' => 'py-2 sm:py-4 shrink-0',
                    ]),

                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable()
                    ->badge()
                    ->color('info')
                    ->extraAttributes([
                        'class' => 'whitespace-nowrap',
                    ]),

                ToggleColumn::make('is_active')
                    ->label('Status')
                    ->onColor('success')
                    ->offColor('danger')
                    ->visibleFrom('md')
                    ->extraAttributes(['class' => 'py-4']),
            ])
            ->modifyQueryUsing(fn ($query) => $query
                ->orderBy('sort_order', 'asc')
                ->orderBy('id', 'asc')
            )
            ->recordActions([
                EditAction::make()
                    ->label('Edit')
                    ->modal()
                    ->modalHeading('Edit Slider Hero')
                    ->modalSubmitActionLabel('Simpan Perubahan')
                    ->modalWidth('xl')
                    ->extraAttributes([
                        'class' => 'hero-action-btn',
                    ]),

                DeleteAction::make()
                    ->label('Hapus')
                    ->modal()
                    ->modalHeading('Hapus Slider Hero')
                    ->modalDescription('Apakah kamu yakin ingin menghapus slider ini?')
                    ->modalSubmitActionLabel('Ya, Hapus')
                    ->extraAttributes([
                        'class' => 'hero-action-btn',
                    ]),
            ])
            ->actionsColumnLabel('Aksi')
            ->extraAttributes([
                'class' => 'max-w-full overflow-x-hidden',
            ]);
    }
}