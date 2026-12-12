<?php

namespace App\Filament\Resources\ProgramDonasis\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProgramDonasisTable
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

                ImageColumn::make('foto')
                    ->label('Foto')
                    ->disk('public')
                    ->stacked()
                    ->limit(3)
                    ->visibleFrom('sm')
                    ->extraAttributes(['class' => 'py-4']),

                TextColumn::make('judul')
                    ->label('Judul Donasi')
                    ->searchable()
                    ->wrap()
                    ->extraAttributes(['class' => 'py-3 sm:py-4 text-xs sm:text-sm font-medium']),

                TextColumn::make('jumlah_kebutuhan')
                    ->label('Jumlah Kebutuhan')
                    ->money('IDR', locale: 'id')
                    ->sortable()
                    ->visibleFrom('sm')
                    ->extraAttributes(['class' => 'py-4']),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make()
                    ->label('Edit')
                    ->icon('heroicon-o-pencil-square'),

                DeleteAction::make()
                    ->label('Hapus')
                    ->icon('heroicon-o-trash')
                    ->modalHeading('Hapus Program Donasi')
                    ->modalDescription('Apakah kamu yakin ingin menghapus program donasi ini?')
                    ->modalSubmitActionLabel('Ya, Hapus')
                    ->modalCancelActionLabel('Cancel'),
            ])
            ->actionsColumnLabel('Aksi');
    }
}