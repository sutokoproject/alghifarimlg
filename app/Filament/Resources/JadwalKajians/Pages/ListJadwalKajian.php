<?php

namespace App\Filament\Resources\JadwalKajians\Pages;

use App\Filament\Resources\JadwalKajians\JadwalKajianResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListJadwalKajians extends ListRecords
{
    protected static string $resource = JadwalKajianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Jadwal Kajian')
                ->icon('heroicon-o-plus')
                ->modalHeading('Tambah Jadwal Kajian')
                ->modalSubmitActionLabel('Simpan')
                ->modalWidth('xl'),
        ];
    }
}
