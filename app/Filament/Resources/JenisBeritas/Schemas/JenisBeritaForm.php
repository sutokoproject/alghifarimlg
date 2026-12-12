<?php

namespace App\Filament\Resources\JenisBeritas\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class JenisBeritaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')
                    ->label('Nama Jenis Berita')
                    ->placeholder('Contoh: Berita Kegiatan')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255)
                    ->columnSpanFull(),
            ]);
    }
}