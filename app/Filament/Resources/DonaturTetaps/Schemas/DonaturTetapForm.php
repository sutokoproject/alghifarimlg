<?php

namespace App\Filament\Resources\DonaturTetaps\Schemas;

use App\Models\DonaturTetapProgram;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DonaturTetapForm
{
    public static function configure(Schema $schema): Schema
    {
        $richToolbar = [
            ['bold', 'italic', 'underline', 'strike'],
            ['h2', 'h3', 'alignStart', 'alignCenter', 'alignEnd'],
            ['bulletList', 'orderedList'],
            ['link', 'undo', 'redo'],
        ];

        return $schema
            ->columns(1)
            ->components([
                Section::make('Pengaturan Program Donatur Tetap')
                    ->columnSpanFull()
                    ->columns(1)
                    ->schema([
                        TextInput::make('judul')
                            ->label('Judul Program')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        RichEditor::make('deskripsi_1')
                            ->label('Deskripsi 1')
                            ->toolbarButtons($richToolbar)
                            ->columnSpanFull(),

                        FileUpload::make('foto_1')
                            ->label('Foto 1')
                            ->image()
                            ->disk('public')
                            ->directory('donatur-tetap')
                            ->visibility('public')
                            ->formatStateUsing(
                                fn ($state) => DonaturTetapProgram::normalizePath($state)
                            )
                            ->dehydrated(fn ($state): bool => filled($state))
                            ->columnSpanFull(),

                        RichEditor::make('deskripsi_2')
                            ->label('Deskripsi 2')
                            ->toolbarButtons($richToolbar)
                            ->columnSpanFull(),

                        FileUpload::make('foto_2')
                            ->label('Foto 2')
                            ->image()
                            ->disk('public')
                            ->directory('donatur-tetap')
                            ->visibility('public')
                            ->formatStateUsing(
                                fn ($state) => DonaturTetapProgram::normalizePath($state)
                            )
                            ->dehydrated(fn ($state): bool => filled($state))
                            ->columnSpanFull(),

                        RichEditor::make('deskripsi_3')
                            ->label('Deskripsi 3')
                            ->toolbarButtons($richToolbar)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
