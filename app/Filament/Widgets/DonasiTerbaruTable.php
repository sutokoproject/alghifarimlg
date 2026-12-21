<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\DonasiOnlines\DonasiOnlineResource;
use App\Models\DonasiOnline;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class DonasiTerbaruTable extends BaseWidget
{
    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Donasi Online Terbaru')
            ->query(
                DonasiOnline::query()
                    ->with('programDonasi')
                    ->latest('tanggal')
                    ->latest('id')
            )
            ->recordUrl(fn (DonasiOnline $record): string => DonasiOnlineResource::getUrl('index'))
            ->columns([
                TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date('d/m/y')
                    ->sortable()
                    ->extraAttributes([
                        'class' => 'whitespace-nowrap text-xs sm:text-sm',
                    ]),

                TextColumn::make('nama')
                    ->label('Donatur')
                    ->formatStateUsing(fn ($state, DonasiOnline $record) => $record->sembunyikan_nama ? 'Hamba Allah' : $state)
                    ->searchable()
                    ->visibleFrom('md'),

                TextColumn::make('programDonasi.judul')
                    ->label('Program')
                    ->default('-')
                    ->wrap()
                    ->visibleFrom('md'),

                TextColumn::make('nominal_donasi')
                    ->label('Nominal')
                    ->money('IDR', locale: 'id')
                    ->sortable()
                    ->extraAttributes([
                        'class' => 'whitespace-nowrap tabular-nums text-xs sm:text-sm',
                    ]),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'done' => 'Done',
                        default => 'Draft',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'done' => 'success',
                        default => 'gray',
                    })
                    ->extraAttributes([
                        'class' => 'whitespace-nowrap',
                    ]),
            ])
            ->recordActions([
                Action::make('lihat')
                    ->label('Detail')
                    ->icon('heroicon-m-arrow-top-right-on-square')
                    ->url(fn (DonasiOnline $record): string => DonasiOnlineResource::getUrl('index'))
                    ->extraAttributes([
                        'class' => 'px-2 sm:px-3',
                    ]),
            ])
            ->paginated([5, 10])
            ->extraAttributes([
                'class' => 'max-w-full overflow-x-hidden',
            ]);
    }
}