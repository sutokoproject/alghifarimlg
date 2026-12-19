<?php

namespace App\Filament\Resources\DonaturTetapPrograms\Pages;

use App\Filament\Resources\DonaturTetapPrograms\DonaturTetapProgramResource;
use App\Models\DonaturTetapProgram;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class ManageDonaturTetapProgram extends EditRecord
{
    protected static string $resource = DonaturTetapProgramResource::class;

    protected string $view = 'filament.donatur-tetaps.list-donatur-tetaps';

    protected function resolveRecord(int|string $key): Model
    {
        return DonaturTetapProgram::query()->firstOrCreate(
            [],
            ['judul' => 'Daftar Donatur Tetap']
        );
    }

    public function mount(int|string|null $record = null): void
    {
        $this->record = DonaturTetapProgram::query()->firstOrCreate(
            [],
            ['judul' => 'Daftar Donatur Tetap']
        );
        $this->fillForm();
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->title('Tersimpan')
            ->body('Data Daftar Donatur Tetap berhasil disimpan.')
            ->success();
    }
}