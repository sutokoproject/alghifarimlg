<?php

namespace App\Filament\Resources\Events\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('No.')
                    ->rowIndex()
                    ->extraAttributes(['class' => 'py-4']),

                ImageColumn::make('foto')
                    ->label('Foto')
                    ->disk('public')
                    ->height(65)
                    ->width(100)
                    ->visibleFrom('sm')
                    ->extraAttributes(['class' => 'py-3 sm:py-4']),

                TextColumn::make('judul')
                    ->label('Judul Event')
                    ->searchable()
                    ->sortable()
                    ->wrap(),

                TextColumn::make('tanggal')
                    ->label('Tanggal Event')
                    ->date('d F Y')
                    ->sortable()
                    ->visibleFrom('sm'),
            ])
            ->defaultSort('tanggal', 'desc')
            ->recordActions([
                EditAction::make()
                    ->label('Edit')
                    ->modal()
                    ->modalHeading('Edit Event')
                    ->modalSubmitActionLabel('Simpan Perubahan')
                    ->modalWidth('xl'),

                DeleteAction::make()
                    ->label('Hapus')
                    ->modal()
                    ->modalHeading('Hapus Event')
                    ->modalDescription('Apakah kamu yakin ingin menghapus event ini?')
                    ->modalSubmitActionLabel('Ya, Hapus'),
            ])
            ->actionsColumnLabel('Aksi');
    }
}
