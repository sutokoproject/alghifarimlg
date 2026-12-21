<?php

namespace App\Filament\Resources\PengaturanAdmins\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PengaturanAdminsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('no')
                    ->label('No.')
                    ->rowIndex(),

                TextColumn::make('no_whatsapp_admin')
                    ->label('Nomor Telepon Admin')
                    ->searchable()
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Edit')
                    ->modalHeading('Edit Nomor Telepon Admin')
                    ->modalWidth('xl')
                    ->mutateDataUsing(function (array $data): array {
                        $data['no_whatsapp_admin'] = preg_replace('/\D/', '', (string) ($data['no_whatsapp_admin'] ?? '')) ?? '';

                        return $data;
                    }),

                DeleteAction::make()
                    ->label('Hapus'),
            ]);
    }
}