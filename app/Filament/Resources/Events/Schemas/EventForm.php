<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('foto')
                    ->label('Foto Event')
                    ->image()
                    ->disk('public')
                    ->directory('events')
                    ->visibility('public')
                    ->maxSize(2048)
                    ->acceptedFileTypes([
                        'image/jpeg',
                        'image/png',
                        'image/webp',
                    ])
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->columnSpanFull(),

                Grid::make([
                    'default' => 1,
                    'sm' => 2,
                ])
                    ->schema([
                        TextInput::make('judul')
                            ->label('Judul Event')
                            ->placeholder('Masukkan judul event')
                            ->required()
                            ->maxLength(255),

                        DatePicker::make('tanggal')
                            ->label('Tanggal Event')
                            ->native(false)
                            ->displayFormat('d/m/Y')
                            ->required(),
                    ])
                    ->columnSpanFull(),

                RichEditor::make('deskripsi')
                    ->label('Deskripsi Event')
                    ->toolbarButtons([
                        ['bold', 'italic', 'underline', 'strike'],
                        ['h2', 'h3', 'alignStart', 'alignCenter', 'alignEnd'],
                        ['bulletList', 'orderedList'],
                        ['link', 'undo', 'redo'],
                    ])
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}