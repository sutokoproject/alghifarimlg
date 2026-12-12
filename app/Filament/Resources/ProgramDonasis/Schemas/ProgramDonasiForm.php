<?php

namespace App\Filament\Resources\ProgramDonasis\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProgramDonasiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Program Donasi')
                    ->schema([
                        TextInput::make('judul')
                            ->label('Judul Donasi')
                            ->placeholder('Contoh: Pembangunan Masjid')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('jumlah_kebutuhan')
                            ->label('Jumlah Kebutuhan')
                            ->numeric()
                            ->integer()
                            ->prefix('Rp')
                            ->minValue(1)
                            ->required(),

                        Textarea::make('detail_program')
                            ->label('Detail Program')
                            ->placeholder('Pembangunan Masjid, Pengadaan Karpet, Pengadaan Al-Qur’an')
                            ->rows(2)
                            ->columnSpanFull(),
                        TextInput::make('nomor_telepon')
                            ->label('Nomor Telepon Masjid')
                            ->tel()
                            ->placeholder('Contoh: 081234567890')
                            ->maxLength(20)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Backgorund Foto Program')
                    ->schema([
                        FileUpload::make('foto')
                            ->label('Foto Program')
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->appendFiles()
                            ->disk('public')
                            ->directory('program-donasi')
                            ->visibility('public')
                            ->maxSize(2048)
                            ->maxFiles(10)
                            ->acceptedFileTypes([
                                'image/jpeg',
                                'image/png',
                                'image/webp',
                            ])
                            ->columnSpanFull()
                            ->extraAttributes([
                                'class' => 'program-donasi-upload',
                            ]),
                    ]),
            ]);
    }
}
