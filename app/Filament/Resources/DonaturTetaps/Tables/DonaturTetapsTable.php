<?php

namespace App\Filament\Resources\DonaturTetaps\Tables;

use App\Models\DonaturTetapProgram;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DonaturTetapsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('No.')
                    ->rowIndex()
                    ->visibleFrom('md'),

                TextColumn::make('judul')
                    ->label('Judul Program')
                    ->searchable()
                    ->sortable()
                    ->wrap(),

                ImageColumn::make('foto_1')
                    ->label('Foto 1')
                    ->disk('public')
                    ->square()
                    ->getStateUsing(
                        fn (DonaturTetapProgram $record): ?string =>
                            DonaturTetapProgram::normalizePath($record->foto_1)
                    )
                    ->visibleFrom('md'),

                ImageColumn::make('foto_2')
                    ->label('Foto 2')
                    ->disk('public')
                    ->square()
                    ->getStateUsing(
                        fn (DonaturTetapProgram $record): ?string =>
                            DonaturTetapProgram::normalizePath($record->foto_2)
                    )
                    ->visibleFrom('md'),

                TextColumn::make('created_at')
                    ->label('Terakhir Diperbarui')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->visibleFrom('md'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Tambah Program')
                    ->modalHeading('Tambah Program Donatur Tetap')
                    ->modalWidth('3xl')
                    ->visible(
                        fn (): bool => ! DonaturTetapProgram::query()->exists()
                    )
                    ->using(function (array $data): DonaturTetapProgram {
                        $record = DonaturTetapProgram::query()->first()
                            ?? new DonaturTetapProgram();

                        $record->fill($data);
                        $record->save();

                        return $record;
                    }),
            ])
            ->actionsColumnLabel('Aksi')
            ->recordActions([
                EditAction::make()
                    ->label('Edit')
                    ->modalHeading('Edit Program Donatur Tetap')
                    ->modalWidth('3xl'),
            ])
            ->defaultSort('id', 'desc')
            ->extraAttributes([
                'class' => 'max-w-full overflow-x-hidden',
            ]);
    }
}
