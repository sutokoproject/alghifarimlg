<?php

namespace App\Filament\Resources\DonaturTetaps\Schemas;

use App\Models\DonaturTetapProgram;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DonaturTetapForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Daftar Donatur Tetap')
                ->schema([
                    TextInput::make('judul')
                        ->label('Judul Program')
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),

                    Textarea::make('deskripsi_1')
                        ->label('Deskripsi 1')
                        ->rows(4)
                        ->columnSpanFull(),

                    FileUpload::make('foto_1')
                        ->label('Foto 1')
                        ->image()
                        ->disk('public')
                        ->directory('donatur-tetap')
                        ->visibility('public')
                        ->formatStateUsing(fn ($state) => DonaturTetapProgram::normalizePath($state))
                        ->dehydrated(fn ($state): bool => filled($state))
                        ->columnSpanFull(),

                    Textarea::make('deskripsi_2')
                        ->label('Deskripsi 2')
                        ->rows(4)
                        ->columnSpanFull(),

                    FileUpload::make('foto_2')
                        ->label('Foto 2')
                        ->image()
                        ->disk('public')
                        ->directory('donatur-tetap')
                        ->visibility('public')
                        ->formatStateUsing(fn ($state) => DonaturTetapProgram::normalizePath($state))
                        ->dehydrated(fn ($state): bool => filled($state))
                        ->columnSpanFull(),

                    Textarea::make('deskripsi_3')
                        ->label('Deskripsi 3')
                        ->rows(4)
                        ->columnSpanFull(),
                ]),
        ]);
    }
}