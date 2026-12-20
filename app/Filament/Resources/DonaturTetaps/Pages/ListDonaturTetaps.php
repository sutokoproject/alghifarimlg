<?php

namespace App\Filament\Resources\DonaturTetaps\Pages;

use App\Filament\Resources\DonaturTetaps\DonaturTetapResource;
use App\Filament\Resources\DonaturTetaps\Schemas\DonaturTetapForm;
use App\Models\DonaturTetapProgram;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Concerns\RestrictsFileUploadsToSchemaComponents;

class ListDonaturTetaps extends Page implements HasSchemas
{
    use InteractsWithSchemas;
    use RestrictsFileUploadsToSchemaComponents;

    protected static string $resource = DonaturTetapResource::class;

    protected string $view = 'filament.donatur-tetaps.list-donatur-tetaps';

    protected static ?string $title = 'Daftar Donatur Tetap';

    public ?DonaturTetapProgram $record = null;

    public ?array $data = [];

    public function mount(): void
    {
        $this->record = DonaturTetapProgram::query()->first()
            ?? new DonaturTetapProgram();

        $this->form->fill($this->record->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return DonaturTetapForm::configure($schema)
            ->statePath('data')
            ->model($this->record);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $this->record ??= new DonaturTetapProgram();

        $this->record->fill($data);
        $this->record->save();

        $this->form->model($this->record)->saveRelationships();

        $this->form->fill($this->record->attributesToArray());

        Notification::make()
            ->title('Berhasil disimpan')
            ->body('Data Daftar Donatur Tetap berhasil diperbarui.')
            ->success()
            ->send();
    }
}
