<?php

namespace App\Filament\Resources\FotoThumbnails\Pages;

use App\Filament\Resources\FotoThumbnails\FotoThumbnailsResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFotoThumbnails extends EditRecord
{
    protected static string $resource = FotoThumbnailsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
