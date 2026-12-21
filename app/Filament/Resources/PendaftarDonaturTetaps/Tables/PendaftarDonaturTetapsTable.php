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
                    ->rowIndex()
                    ->visibleFrom('md'),

                TextColumn::make('nama')
                    ->label('Nama Donatur')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->lineClamp(2)
                    ->extraAttributes([
                        'class' => 'min-w-[110px] max-w-[150px] md:max-w-none text-xs sm:text-sm',
                    ]),

                TextColumn::make('no_handphone')
                    ->label('No. WhatsApp')
                    ->searchable()
                    ->visibleFrom('md'),

                TextColumn::make('nominal_komitmen')
                    ->label('Komitmen')
                    ->money('IDR', locale: 'id')
                    ->sortable()
                    ->extraAttributes([
                        'class' => 'whitespace-nowrap tabular-nums text-xs sm:text-sm',
                    ]),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'verified' => 'Terverifikasi',
                        default => 'Draft',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'verified' => 'success',
                        default => 'gray',
                    })
                    ->sortable()
                    ->extraAttributes([
                        'class' => 'whitespace-nowrap',
                    ]),

                ToggleColumn::make('is_active')
                    ->label('Status Aktif')
                    ->visibleFrom('md')
                    ->afterStateUpdated(function (PendaftarDonaturTetap $record, bool $state): void {
                        Notification::make()
                            ->title('Status donatur diperbarui')
                            ->body("Donatur \"{$record->nama}\" sekarang " . ($state ? 'aktif' : 'nonaktif') . '.')
                            ->info()
                            ->send();
                    }),
            ])
            ->defaultSort('created_at', 'desc')
            ->actionsColumnLabel('Aksi')
            ->recordActions([
                EditAction::make()
                    ->label('Edit')
                    ->modalHeading('Edit Pendaftar Donatur Tetap')
                    ->modalWidth('2xl')
                    ->extraAttributes([
                        'class' => 'pendaftar-action-btn',
                    ]),

                DeleteAction::make()
                    ->label('Hapus')
                    ->extraAttributes([
                        'class' => 'pendaftar-action-btn',
                    ]),
            ])
            ->extraAttributes([
                'class' => 'max-w-full overflow-x-hidden',
            ]);
    }
}