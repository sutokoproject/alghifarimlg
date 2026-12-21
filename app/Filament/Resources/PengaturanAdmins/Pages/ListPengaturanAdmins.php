<?php

namespace App\Filament\Resources\PengaturanAdmins\Pages;

use App\Filament\Resources\PengaturanAdmins\PengaturanAdminResource;
use App\Models\PengaturanAdmin;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListPengaturanAdmins extends ListRecords
{
    protected static string $resource = PengaturanAdminResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Nomor Admin')
                ->modalHeading('Tambah Nomor Telepon Admin')
                ->modalWidth('xl')
                ->mutateDataUsing(function (array $data): array {
                    $data['no_whatsapp_admin'] = preg_replace('/\D/', '', (string) ($data['no_whatsapp_admin'] ?? '')) ?? '';

                    return $data;
                })
                ->after(function (PengaturanAdmin $record): void {
                    Notification::make()
                        ->title('Nomor admin disimpan')
                        ->body("Nomor WhatsApp admin \"{$record->no_whatsapp_admin}\" berhasil ditambahkan.")
                        ->info()
                        ->send();
                }),
        ];
    }
}