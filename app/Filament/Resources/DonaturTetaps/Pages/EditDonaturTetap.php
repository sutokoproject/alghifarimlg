<?php

namespace App\Filament\Resources\DonaturTetaps\Pages;

use App\Filament\Resources\DonaturTetaps\DonaturTetapResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDonaturTetaps extends EditRecord
{
    protected static string $resource = DonaturTetapResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
