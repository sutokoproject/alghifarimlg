<?php

namespace App\Filament\Resources\DonasiOnlines\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DonasiOnlinesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('no')
                    ->label('No')
                    ->rowIndex()
                    ->visibleFrom('md'),

                TextColumn::make('nama_tampil')
                    ->label('Nama')
                    ->visibleFrom('md')
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->where(function (Builder $q) use ($search) {
                            $q->where('nama', 'like', "%{$search}%")
                                ->orWhere('alamat', 'like', "%{$search}%");
                        });
                    }),

                TextColumn::make('no_handphone')
                    ->label('No. Handphone')
                    ->visibleFrom('md')
                    ->searchable(),

                TextColumn::make('alamat')
                    ->label('Alamat')
                    ->placeholder('-')
                    ->limit(35)
                    ->visibleFrom('md'),

                TextColumn::make('nominal_donasi')
                    ->label('Nominal Donasi')
                    ->money('IDR', locale: 'id')
                    ->sortable()
                    ->extraAttributes([
                        'class' => 'whitespace-nowrap tabular-nums text-xs sm:text-sm',
                    ]),

                TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable()
                    ->extraAttributes([
                        'class' => 'whitespace-nowrap text-xs sm:text-sm',
                    ]),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => strtoupper($state))
                    ->color(fn (string $state): string => match ($state) {
                        'done' => 'success',
                        default => 'warning',
                    })
                    ->extraAttributes([
                        'class' => 'whitespace-nowrap',
                    ]),
            ])
            ->filters([
                SelectFilter::make('program_donasi_id')
                    ->label('Program Donasi')
                    ->relationship('programDonasi', 'judul'),
                Filter::make('tanggal')
                    ->label('Tanggal')
                    ->schema([
                        DatePicker::make('dari_tanggal')
                            ->label('Dari Tanggal')
                            ->native(false),
                        DatePicker::make('sampai_tanggal')
                            ->label('Sampai Tanggal')
                            ->native(false),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['dari_tanggal'] ?? null,
                                fn (Builder $q, $date) => $q->whereDate('tanggal', '>=', $date)
                            )
                            ->when(
                                $data['sampai_tanggal'] ?? null,
                                fn (Builder $q, $date) => $q->whereDate('tanggal', '<=', $date)
                            );
                    }),

                Filter::make('nominal')
                    ->label('Nominal')
                    ->schema([
                        Select::make('urutan_nominal')
                            ->label('Urutan Nominal')
                            ->options([
                                'asc' => 'Terkecil ke Terbesar (ASC)',
                                'desc' => 'Terbesar ke Terkecil (DESC)',
                            ]),
                        TextInput::make('nominal_min')
                            ->label('Nominal Dari (Rp)')
                            ->numeric()
                            ->minValue(0),
                        TextInput::make('nominal_max')
                            ->label('Nominal Sampai (Rp)')
                            ->numeric()
                            ->minValue(0),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                filled($data['nominal_min'] ?? null),
                                fn (Builder $q) => $q->where('nominal_donasi', '>=', (int) $data['nominal_min'])
                            )
                            ->when(
                                filled($data['nominal_max'] ?? null),
                                fn (Builder $q) => $q->where('nominal_donasi', '<=', (int) $data['nominal_max'])
                            )
                            ->when(
                                in_array($data['urutan_nominal'] ?? null, ['asc', 'desc'], true),
                                fn (Builder $q) => $q->reorder('nominal_donasi', $data['urutan_nominal'])
                            );
                    }),

                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draft',
                        'done' => 'Done',
                    ]),
            ], layout: FiltersLayout::Modal)
            ->filtersFormWidth(Width::Medium)
            ->defaultSort('tanggal', 'desc')
            ->recordActions([
                EditAction::make()
                    ->modalHeading('Edit Donasi Online')
                    ->modalWidth(Width::Medium)
                    ->modalSubmitActionLabel('Simpan Perubahan')
                    ->extraAttributes([
                        'class' => 'donasi-action-btn',
                    ])
                    ->mutateDataUsing(function (array $data): array {
                        $digits = (int) preg_replace('/\D/', '', (string) ($data['nominal_donasi'] ?? 0));

                        if ($digits < 1000) {
                            throw \Illuminate\Validation\ValidationException::withMessages([
                                'nominal_donasi' => 'Nominal donasi minimal Rp 1.000.',
                            ]);
                        }

                        $data['nominal_donasi'] = $digits;

                        return $data;
                    }),
                DeleteAction::make()
                    ->extraAttributes([
                        'class' => 'donasi-action-btn',
                    ]),
            ])
            ->actionsColumnLabel('Aksi')
            ->extraAttributes([
                'class' => 'max-w-full overflow-x-hidden',
            ]);
    }
}