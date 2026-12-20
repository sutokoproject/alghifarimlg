<?php

namespace App\Filament\Resources\PendaftarDonaturTetaps\Pages;

use App\Filament\Resources\PendaftarDonaturTetaps\PendaftarDonaturTetapResource;
use App\Models\PendaftarDonaturTetap;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListPendaftarDonaturTetaps extends ListRecords
{
    protected static string $resource = PendaftarDonaturTetapResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Pendaftar')
                ->modalHeading('Tambah Pendaftar Donatur Tetap')
                ->modalWidth('2xl')
                ->after(function (PendaftarDonaturTetap $record): void {
                    Notification::make()
                        ->title('Pendaftar ditambahkan')
                        ->body("Data donatur tetap \"{$record->nama}\" berhasil disimpan.")
                        ->info()
                        ->send();
                }),
        ];
    }
}