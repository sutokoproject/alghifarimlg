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
                    ->rowIndex()
                    ->visibleFrom('md'),

                ImageColumn::make('foto')
                    ->label('Foto')
                    ->disk('public')
                    ->square()
                    ->visibleFrom('md')
                    ->getStateUsing(fn (ProgramDonasi $record): ?string => $record->foto_path),

                TextColumn::make('judul')
                    ->label('Nama Program')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->lineClamp(2)
                    ->extraAttributes([
                        'class' => 'min-w-[140px] max-w-[220px] md:max-w-none text-xs sm:text-sm',
                    ]),

                TextColumn::make('jumlah_kebutuhan')
                    ->label('Kebutuhan')
                    ->money('IDR', locale: 'id')
                    ->sortable()
                    ->visibleFrom('md'),

                TextColumn::make('saldo_masuk')
                    ->label('Saldo Masuk')
                    ->visibleFrom('md')
                    ->state(fn (ProgramDonasi $record): string => 'Rp ' . number_format($record->saldo_masuk, 0, ',', '.')),

                TextColumn::make('saldo_kekurangan')
                    ->label('Kekurangan')
                    ->visibleFrom('md')
                    ->state(fn (ProgramDonasi $record): string => 'Rp ' . number_format($record->saldo_kekurangan, 0, ',', '.')),

                ToggleColumn::make('is_active')
                    ->label('Status')
                    ->visibleFrom('md')
                    ->updateStateUsing(function (ProgramDonasi $record, bool $state): bool {
                        if (! $state) {
                            $hasOtherActive = ProgramDonasi::query()
                                ->where('is_active', true)
                                ->where('id', '!=', $record->id)
                                ->exists();

                            if (! $hasOtherActive) {
                                Notification::make()
                                    ->title('Tidak dapat menonaktifkan')
                                    ->body('Wajib ada 1 program yang aktif. Untuk mematikan program ini, silakan aktifkan program lain terlebih dahulu.')
                                    ->warning()
                                    ->send();

                                return true;
                            }
                        }

                        if ($state) {
                            ProgramDonasi::query()
                                ->where('id', '!=', $record->id)
                                ->where('is_active', true)
                                ->update(['is_active' => false]);

                            Notification::make()
                                ->title('Program aktif diperbarui')
                                ->body("Program \"{$record->judul}\" sekarang aktif. Program lain otomatis dinonaktifkan.")
                                ->info()
                                ->send();
                        }

                        $record->update(['is_active' => $state]);

                        return $state;
                    }),
            ])
            ->actionsColumnLabel('Aksi')
            ->recordActions([
                EditAction::make()
                    ->label('Edit')
                    ->modalHeading('Edit Infaq Sekarang')
                    ->modalWidth('2xl')
                    ->extraAttributes([
                        'class' => 'program-action-btn',
                    ]),

                DeleteAction::make()
                    ->label('Hapus')
                    ->extraAttributes([
                        'class' => 'program-action-btn',
                    ])
                    ->before(function (DeleteAction $action, ProgramDonasi $record): void {
                        if ($record->is_active) {
                            Notification::make()
                                ->title('Tidak dapat menghapus')
                                ->body('Silahkan nonaktifkan status program ini untuk menghapus.')
                                ->warning()
                                ->send();

                            $action->halt();
                        }
                    }),
            ])
            ->extraAttributes([
                'class' => 'max-w-full overflow-x-hidden',
            ]);
    }
}