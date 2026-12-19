<?php

namespace App\Filament\Resources\ProgramDonasis\Pages;

use App\Filament\Resources\ProgramDonasis\ProgramDonasiResource;
use App\Models\ProgramDonasi;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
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
                ->modalWidth('2xl')
                ->after(function (ProgramDonasi $record): void {
                    if ($record->is_active) {
                        Notification::make()
                            ->title('Program aktif diperbarui')
                            ->body("Program \"{$record->judul}\" diset aktif. Program lain otomatis dinonaktifkan.")
                            ->info()
                            ->send();
                    }
                }),
        ];
    }
}