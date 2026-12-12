<?php

namespace App\Filament\Resources\JenisBeritas\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class JenisBeritasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('No.')
                    ->rowIndex(),

                TextColumn::make('nama')
                    ->label('Nama Jenis Berita')
                    ->searchable()
                    ->sortable(),
            ])
            ->defaultSort('nama')
            ->recordActions([
                EditAction::make()
                    ->label('Edit')
                    ->modalHeading('Edit Jenis Berita')
                    ->modalSubmitActionLabel('Simpan Perubahan'),

                DeleteAction::make()
                    ->label('Hapus')
                    ->modalHeading('Hapus Jenis Berita')
                    ->modalDescription('Apakah kamu yakin ingin menghapus jenis berita ini?')
                    ->modalSubmitActionLabel('Ya, Hapus'),
            ])
            ->actionsColumnLabel('Aksi');
    }
}