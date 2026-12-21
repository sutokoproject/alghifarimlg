<?php

namespace App\Filament\Resources\PengaturanAdmins\Pages;

use App\Filament\Resources\PengaturanAdmins\PengaturanAdminResource;
use App\Models\PengaturanAdmin;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditPengaturanAdmin extends EditRecord
{
    protected static string $resource = PengaturanAdminResource::class;

    protected static ?string $title = 'Nomor Telepon Admin';

    public function mount(int|string|null $record = null): void
    {
        $existing = PengaturanAdmin::query()->oldest('id')->first();

        if (! $existing) {
            $existing = PengaturanAdmin::query()->create([
                'no_whatsapp_admin' => '',
            ]);
        }

        parent::mount($existing->getKey());
    }

    protected function resolveRecord(int|string $key): Model
    {
        return PengaturanAdmin::query()->findOrFail($key);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['no_whatsapp_admin'] = preg_replace('/\D/', '', (string) ($data['no_whatsapp_admin'] ?? '')) ?? '';

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [];
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->title('Tersimpan')
            ->body('Nomor telepon admin berhasil diperbarui.')
            ->success();
    }
}