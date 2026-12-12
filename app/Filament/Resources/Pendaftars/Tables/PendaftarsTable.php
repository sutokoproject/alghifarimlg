<?php

namespace App\Filament\Resources\Pendaftars\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PendaftarsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('No.')
                    ->rowIndex(),

                TextColumn::make('nama_lengkap')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable()
                    ->wrap(),

                TextColumn::make('nomor_telepon')
                    ->label('Nomor Telepon')
                    ->searchable(),

                TextColumn::make('alamat')
                    ->label('Alamat')
                    ->searchable()
                    ->wrap(),
            ])
            ->filters([
                SelectFilter::make('event_id')
                    ->label('Filter Event')
                    ->relationship('event', 'judul')
                    ->searchable()
                    ->preload(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make()
                    ->label('Edit')
                    ->icon('heroicon-o-pencil-square')
                    ->modalHeading('Edit Data Pendaftar')
                    ->modalSubmitActionLabel('Simpan Perubahan')
                    ->modalWidth('lg'),

                DeleteAction::make()
                    ->label('Hapus')
                    ->icon('heroicon-o-trash')
                    ->modalHeading('Hapus Pendaftar')
                    ->modalDescription('Apakah kamu yakin ingin menghapus data pendaftar ini?')
                    ->modalSubmitActionLabel('Ya, Hapus'),
            ])
            ->actionsColumnLabel('Aksi');
    }
}