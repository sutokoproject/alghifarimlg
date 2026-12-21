<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\DonasiOnlines\DonasiOnlineResource;
use App\Models\DonasiOnline;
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
            ->recordUrl(fn (): string => DonasiOnlineResource::getUrl('index'))
            ->columns([
                TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('nama')
                    ->label('Donatur')
                    ->formatStateUsing(fn ($state, DonasiOnline $record) => $record->sembunyikan_nama ? 'Hamba Allah' : $state)
                    ->searchable(),

                TextColumn::make('programDonasi.judul')
                    ->label('Program')
                    ->default('-')
                    ->wrap(),

                TextColumn::make('nominal_donasi')
                    ->label('Nominal')
                    ->money('IDR', locale: 'id')
                    ->sortable(),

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
                    }),
            ])
            ->paginated([5, 10]);
    }
}