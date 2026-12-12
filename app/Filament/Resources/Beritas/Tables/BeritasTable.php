<?php

namespace App\Filament\Resources\Beritas\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BeritasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('No.')
                    ->rowIndex(),

                ImageColumn::make('foto')
                    ->label('Foto')
                    ->disk('public')
                    ->height(65)
                    ->width(100)
                    ->visibleFrom('sm'),

                TextColumn::make('judul')
                    ->label('Judul Berita')
                    ->searchable()
                    ->sortable()
                    ->wrap(),

                TextColumn::make('jenisBerita.nama')
                    ->label('Jenis Berita')
                    ->sortable()
                    ->visibleFrom('sm'),

                TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date('d F Y')
                    ->sortable()
                    ->visibleFrom('sm'),
            ])
            ->defaultSort('tanggal', 'desc')
            ->recordActions([
                EditAction::make()
                    ->label('Edit')
                    ->modal()
                    ->modalHeading('Edit Berita')
                    ->modalSubmitActionLabel('Simpan Perubahan')
                    ->modalWidth('xl'),

                DeleteAction::make()
                    ->label('Hapus')
                    ->modal()
                    ->modalHeading('Hapus Berita')
                    ->modalDescription('Apakah kamu yakin ingin menghapus berita ini?')
                    ->modalSubmitActionLabel('Ya, Hapus'),
            ])
            ->actionsColumnLabel('Aksi');
    }
}
