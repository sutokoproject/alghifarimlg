<?php

namespace App\Filament\Resources\Beritas\Schemas;

use App\Models\JenisBerita;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BeritaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('foto')
                    ->label('Foto')
                    ->image()
                    ->disk('public')
                    ->directory('gift/banner')
                    ->visibility('public')
                    ->required()
                    ->columnSpanFull(),

                TextInput::make('judul')
                    ->label('Judul Berita')
                    ->placeholder('Masukkan judul berita')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),

                Select::make('jenis_berita_id')
                    ->label('Jenis Berita')
                    ->relationship('jenisBerita', 'nama')
                    ->searchable()
                    ->preload()
                    ->required(),

                DatePicker::make('tanggal')
                    ->label('Tanggal Berita')
                    ->native(false)
                    ->displayFormat('d/m/Y')
                    ->required(),

                Textarea::make('deskripsi')
                    ->label('Deskripsi Berita')
                    ->placeholder('Tuliskan deskripsi berita...')
                    ->rows(6)
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}