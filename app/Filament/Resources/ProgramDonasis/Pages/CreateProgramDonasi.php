<?php

namespace App\Filament\Resources\ProgramDonasis\Pages;

use App\Filament\Resources\ProgramDonasis\ProgramDonasiResource;
use App\Models\ProgramDonasi;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateProgramDonasi extends CreateRecord
{
    protected static string $resource = ProgramDonasiResource::class;

    protected static ?string $title = 'Pengaturan Program Donasi';

    public function mount(): void
    {
        parent::mount();

        $record = ProgramDonasi::query()->first();

        if ($record) {
            $this->form->fill($record->attributesToArray());
        }
    }

    protected function handleRecordCreation(array $data): Model
    {
        $record = ProgramDonasi::query()->first();

        if (! $record) {
            $record = new ProgramDonasi();
        }

        $record->fill($data);
        $record->save();

        return $record;
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()
                ->label(fn (): string => $this->hasUnsavedChanges()
                    ? 'Simpan Perubahan'
                    : 'Simpan')
                ->color(fn (): string => $this->hasUnsavedChanges()
                    ? 'warning'
                    : 'primary'),
        ];
    }

    protected function hasUnsavedChanges(): bool
    {
        $record = ProgramDonasi::query()->first();

        if (! $record) {
            return false;
        }

        $fields = [
            'judul',
            'jumlah_kebutuhan',
            'detail_program',
            'foto',
        ];

        $current = collect($fields)
            ->mapWithKeys(fn ($field) => [
                $field => $this->data[$field] ?? null,
            ])
            ->all();

        $original = $record->only($fields);

        return $current != $original;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
