<?php

namespace App\Filament\Resources\ProgramDonasis\Pages;

use App\Filament\Resources\ProgramDonasis\ProgramDonasiResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProgramDonasi extends EditRecord
{
    protected static string $resource = ProgramDonasiResource::class;

    protected static ?string $title = 'Edit Program Donasi';

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->label('Hapus')
                ->icon('heroicon-o-trash'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}