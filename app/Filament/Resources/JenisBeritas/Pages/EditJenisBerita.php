<?php

namespace App\Filament\Resources\JenisBeritas\Pages;

use App\Filament\Resources\JenisBeritas\JenisBeritaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditJenisBerita extends EditRecord
{
    protected static string $resource = JenisBeritaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
