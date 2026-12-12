<?php

namespace App\Filament\Resources\FotoThumbnails\Pages;

use App\Filament\Resources\FotoThumbnails\FotoThumbnailResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFotoThumbnails extends ListRecords
{
    protected static string $resource = FotoThumbnailResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Foto Thumbnail')
                ->icon('heroicon-o-plus')
                ->modalHeading('Tambah Foto Thumbnail')
                ->modalSubmitActionLabel('Simpan')
                ->modalWidth('xl'),
        ];
    }
}