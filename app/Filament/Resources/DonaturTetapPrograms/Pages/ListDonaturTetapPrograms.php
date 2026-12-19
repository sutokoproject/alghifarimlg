<?php

namespace App\Filament\Resources\DonaturTetapPrograms\Pages;

use App\Filament\Resources\DonaturTetapPrograms\DonaturTetapProgramResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDonaturTetapPrograms extends ListRecords
{
    protected static string $resource = DonaturTetapProgramResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
