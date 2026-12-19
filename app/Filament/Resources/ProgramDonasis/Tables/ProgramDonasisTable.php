<?php

namespace App\Filament\Resources\ProgramDonasis\Tables;

use App\Models\ProgramDonasi;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class ProgramDonasisTable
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
                    ->square()
                    ->getStateUsing(fn (ProgramDonasi $record): ?string => $record->foto_path),

                TextColumn::make('judul')
                    ->label('Nama Program')
                    ->searchable()
                    ->sortable()
                    ->wrap(),

                TextColumn::make('jumlah_kebutuhan')
                    ->label('Kebutuhan')
                    ->money('IDR', locale: 'id')
                    ->sortable(),

                TextColumn::make('saldo_masuk')
                    ->label('Saldo Masuk')
                    ->state(fn (ProgramDonasi $record): string => 'Rp ' . number_format($record->saldo_masuk, 0, ',', '.')),

                TextColumn::make('saldo_kekurangan')
                    ->label('Kekurangan')
                    ->state(fn (ProgramDonasi $record): string => 'Rp ' . number_format($record->saldo_kekurangan, 0, ',', '.')),

                ToggleColumn::make('is_active')
                    ->label('Status')
                    ->afterStateUpdated(function (ProgramDonasi $record, bool $state): void {
                        if ($state) {
                            Notification::make()
                                ->title('Program aktif diperbarui')
                                ->body("Program \"{$record->judul}\" sekarang aktif. Program lain otomatis dinonaktifkan.")
                                ->info()
                                ->send();
                        }
                    }),
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Edit')
                    ->modalHeading('Edit Infaq Sekarang')
                    ->modalWidth('2xl'),

                DeleteAction::make()
                    ->label('Hapus'),
            ]);
    }
}