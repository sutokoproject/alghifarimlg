<?php

namespace App\Filament\Resources\PengaturanAdmins\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PengaturanAdminForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('no_whatsapp_admin')
                ->label('Nomor Telepon Admin (WhatsApp)')
                ->placeholder('08xxxxxxxxxx')
                ->tel()
                ->required()
                ->minLength(8)
                ->maxLength(30)
                ->rules(['regex:/^[0-9+\-\s()]+$/'])
                ->columnSpanFull(),
        ]);
    }
}