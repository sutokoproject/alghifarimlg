<?php

namespace App\Filament\Resources\JadwalKajians\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class JadwalKajiansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->orderByRaw("
                    CASE hari
                        WHEN 'senin' THEN 1
                        WHEN 'selasa' THEN 2
                        WHEN 'rabu' THEN 3
                        WHEN 'kamis' THEN 4
                        WHEN 'jumat' THEN 5
                        WHEN 'sabtu' THEN 6
                        WHEN 'ahad' THEN 7
                    END
                ")
                ->orderByRaw("
                    CASE
                        WHEN JSON_CONTAINS(pekan, '\"pekan_1\"') THEN 1
                        WHEN JSON_CONTAINS(pekan, '\"pekan_2\"') THEN 2
                        WHEN JSON_CONTAINS(pekan, '\"pekan_3\"') THEN 3
                        WHEN JSON_CONTAINS(pekan, '\"pekan_4\"') THEN 4
                        WHEN JSON_CONTAINS(pekan, '\"pekan_5\"') THEN 5
                        WHEN JSON_CONTAINS(pekan, '\"full\"') THEN 6
                        ELSE 7
                    END
                ")
                ->orderByRaw("
                    CASE kategori
                        WHEN 'subuh' THEN 1
                        WHEN 'maghrib' THEN 2
                    END
                ")
                ->orderBy('nama_kajian')
            )
            ->columns([
                TextColumn::make('id')
                    ->label('No.')
                    ->rowIndex()
                    ->visibleFrom('md'),

                TextColumn::make('hari')
                    ->label('Hari')
                    ->formatStateUsing(fn ($state) => ucfirst($state))
                    ->extraAttributes([
                        'class' => 'whitespace-nowrap text-xs sm:text-sm',
                    ]),

                TextColumn::make('pekan')
                    ->label('Pekan')
                    ->badge()
                    ->visibleFrom('md')
                    ->state(function ($record): array {
                        $raw = $record->pekan ?? [];

                        if (is_array($raw)) {
                            $items = $raw;
                        } else {
                            $decoded = json_decode((string) $raw, true);
                            $items = json_last_error() === JSON_ERROR_NONE && is_array($decoded)
                                ? $decoded
                                : [$raw];
                        }

                        $urutanPekan = [
                            'pekan_1' => 1,
                            'pekan_2' => 2,
                            'pekan_3' => 3,
                            'pekan_4' => 4,
                            'pekan_5' => 5,
                            'full' => 6,
                        ];

                        return collect($items)
                            ->flatten()
                            ->filter(fn ($item) => filled($item))
                            ->map(fn ($item) => trim((string) $item))
                            ->unique()
                            ->sortBy(fn (string $item): int => $urutanPekan[$item] ?? 99)
                            ->values()
                            ->all();
                    })
                    ->formatStateUsing(fn ($state): string => match ((string) $state) {
                        'pekan_1' => 'Pekan 1',
                        'pekan_2' => 'Pekan 2',
                        'pekan_3' => 'Pekan 3',
                        'pekan_4' => 'Pekan 4',
                        'pekan_5' => 'Pekan 5',
                        'full' => 'Full',
                        default => (string) $state,
                    })
                    ->wrap(),

                TextColumn::make('kategori')
                    ->label('Kategori')
                    ->visibleFrom('md')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'subuh' => "Ba'da Subuh",
                        'maghrib' => "Ba'da Maghrib",
                        default => $state,
                    }),

                TextColumn::make('nama_kajian')
                    ->label('Nama Kajian')
                    ->searchable()
                    ->visibleFrom('md')
                    ->wrap(),

                TextColumn::make('nama_ustadz')
                    ->label('Nama Ustadz')
                    ->searchable()
                    ->wrap()
                    ->lineClamp(2)
                    ->extraAttributes([
                        'class' => 'min-w-[120px] max-w-[180px] md:max-w-none text-xs sm:text-sm',
                    ]),
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Edit')
                    ->modal()
                    ->modalHeading('Edit Jadwal Kajian')
                    ->modalSubmitActionLabel('Simpan Perubahan')
                    ->modalWidth('xl')
                    ->extraAttributes([
                        'class' => 'jadwal-action-btn',
                    ]),

                DeleteAction::make()
                    ->label('Hapus')
                    ->modal()
                    ->modalHeading('Hapus Jadwal Kajian')
                    ->modalDescription('Apakah kamu yakin ingin menghapus jadwal kajian ini?')
                    ->modalSubmitActionLabel('Ya, Hapus')
                    ->extraAttributes([
                        'class' => 'jadwal-action-btn',
                    ]),
            ])
            ->actionsColumnLabel('Aksi')
            ->extraAttributes([
                'class' => 'max-w-full overflow-x-hidden',
            ]);
    }
}