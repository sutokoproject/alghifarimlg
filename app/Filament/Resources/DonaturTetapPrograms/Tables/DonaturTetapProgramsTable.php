<?php

namespace App\Filament\Resources\DonaturTetapPrograms\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DonaturTetapProgramsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul')->label('Judul Program')->searchable(),
                TextColumn::make('deskripsi_1')->label('Deskripsi 1')->limit(60),
                ImageColumn::make('foto_1')->label('Foto 1')->disk('public')->square(),
                ImageColumn::make('foto_2')->label('Foto 2')->disk('public')->square(),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}