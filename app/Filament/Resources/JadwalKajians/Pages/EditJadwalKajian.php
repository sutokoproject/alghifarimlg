<?php

namespace App\Filament\Resources\JadwalKajians\Pages;

use App\Filament\Resources\JadwalKajians\JadwalKajianResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditJadwalKajian extends EditRecord
{
    protected static string $resource = JadwalKajianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
