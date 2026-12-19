<?php

namespace App\Filament\Resources\ProgramDonasis\Pages;

use App\Filament\Resources\ProgramDonasis\ProgramDonasiResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProgramDonasis extends ListRecords
{
    protected static string $resource = ProgramDonasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Program')
                ->modalHeading('Tambah Program Donasi')
                ->modalWidth('2xl'),
        ];
    }
}