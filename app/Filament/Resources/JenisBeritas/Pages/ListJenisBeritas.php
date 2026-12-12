<?php

namespace App\Filament\Resources\JenisBeritas\Pages;

use App\Filament\Resources\JenisBeritas\JenisBeritaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListJenisBeritas extends ListRecords
{
    protected static string $resource = JenisBeritaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Jenis Berita')
                ->icon('heroicon-o-plus')
                ->modalHeading('Tambah Jenis Berita')
                ->modalSubmitActionLabel('Simpan')
                ->modalWidth('lg'),
        ];
    }
}