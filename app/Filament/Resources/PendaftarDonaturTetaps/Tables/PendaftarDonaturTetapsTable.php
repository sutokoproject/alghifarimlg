<?php

namespace App\Filament\Resources\PendaftarDonaturTetaps\Tables;

use App\Models\PendaftarDonaturTetap;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class PendaftarDonaturTetapsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('No.')
                    ->rowIndex(),

                TextColumn::make('nama')
                    ->label('Nama Donatur')
                    ->searchable()
                    ->sortable()
                    ->wrap(),

                TextColumn::make('no_handphone')
                    ->label('No. WhatsApp')
                    ->searchable(),

                TextColumn::make('nominal_komitmen')
                    ->label('Komitmen')
                    ->money('IDR', locale: 'id')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'verified' => 'Terverifikasi',
                        'inactive' => 'Nonaktif',
                        default => 'Draft',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'verified' => 'success',
                        'inactive' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),

                ToggleColumn::make('is_active')
                    ->label('Status Aktif')
                    ->afterStateUpdated(function (PendaftarDonaturTetap $record, bool $state): void {
                        Notification::make()
                            ->title('Status donatur diperbarui')
                            ->body("Donatur \"{$record->nama}\" sekarang " . ($state ? 'aktif' : 'nonaktif') . '.')
                            ->info()
                            ->send();
                    }),
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Edit')
                    ->modalHeading('Edit Pendaftar Donatur Tetap')
                    ->modalWidth('2xl'),

                DeleteAction::make()
                    ->label('Hapus'),
            ]);
    }
}