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
                    ->visibleFrom('sm')
                    ->extraAttributes(['class' => 'py-4']),

                ImageColumn::make('image_path')
                    ->label('Foto')
                    ->disk('public')
                    ->height(75)
                    ->width(130)
                    ->extraAttributes(['class' => 'py-3 sm:py-4']),

                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable()
                    ->badge()
                    ->color('info'),

                ToggleColumn::make('is_active')
                    ->label('Status')
                    ->onColor('success')
                    ->offColor('danger')
                    ->visibleFrom('sm')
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
                    ->modalWidth('xl'),

                DeleteAction::make()
                    ->label('Hapus')
                    ->modal()
                    ->modalHeading('Hapus Slider Hero')
                    ->modalDescription('Apakah kamu yakin ingin menghapus slider ini?')
                    ->modalSubmitActionLabel('Ya, Hapus'),
            ])
            ->actionsColumnLabel('Aksi');
    }
}
