<?php

namespace App\Filament\Resources\FotoThumbnails\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class FotoThumbnailsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('no')
                    ->label('No.')
                    ->rowIndex()
                    ->extraAttributes(['class' => 'py-4']),

                ImageColumn::make('image_path')
                    ->label('Foto')
                    ->disk('public')
                    ->height(75)
                    ->width(130)
                    ->extraAttributes(['class' => 'py-3 sm:py-4']),

                TextColumn::make('urutan')
                    ->label('Urutan')
                    ->sortable()
                    ->alignCenter()
                    ->extraAttributes(['class' => 'py-4']),

                ToggleColumn::make('is_active')
                    ->label('Status')
                    ->onColor('success')
                    ->offColor('danger')
                    ->visibleFrom('sm')
                    ->extraAttributes(['class' => 'py-4']),
            ])
            ->defaultSort('urutan', 'asc')
            ->recordActions([
                EditAction::make()
                    ->label('Edit')
                    ->modal()
                    ->modalHeading('Edit Foto Thumbnail')
                    ->modalSubmitActionLabel('Simpan Perubahan')
                    ->modalWidth('xl'),

                DeleteAction::make()
                    ->label('Hapus')
                    ->modal()
                    ->modalHeading('Hapus Foto Thumbnail')
                    ->modalDescription('Apakah kamu yakin ingin menghapus foto thumbnail ini?')
                    ->modalSubmitActionLabel('Ya, Hapus'),
            ])
            ->actionsColumnLabel('Aksi');
    }
}