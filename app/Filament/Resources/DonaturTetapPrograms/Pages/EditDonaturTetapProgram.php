<?php

namespace App\Filament\Resources\DonaturTetapPrograms\Pages;

use App\Filament\Resources\DonaturTetapPrograms\DonaturTetapProgramResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDonaturTetapProgram extends EditRecord
{
    protected static string $resource = DonaturTetapProgramResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
