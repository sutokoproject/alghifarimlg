<?php

namespace App\Filament\Resources\PendaftarDonaturTetaps\Pages;

use App\Filament\Resources\PendaftarDonaturTetaps\PendaftarDonaturTetapResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManagePendaftarDonaturTetaps extends ManageRecords
{
    protected static string $resource = PendaftarDonaturTetapResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
