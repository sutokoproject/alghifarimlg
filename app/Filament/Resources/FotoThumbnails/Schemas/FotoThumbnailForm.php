<?php

namespace App\Filament\Resources\FotoThumbnails\Schemas;

use App\Models\FotoThumbnail;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class FotoThumbnailForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image_path')
                    ->label('Foto Thumbnail')
                    ->image()
                    ->disk('public')
                    ->directory('foto-thumbnails')
                    ->visibility('public')
                    ->imageEditor()
                    ->maxSize(2048)
                    ->acceptedFileTypes([
                        'image/jpeg',
                        'image/png',
                        'image/webp',
                    ])
                    ->required()
                    ->columnSpanFull(),

                Grid::make([
                    'default' => 2,
                    'sm' => 2,
                ])
                    ->schema([
                        Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->default(true)
                            ->inline(false),

                        TextInput::make('urutan')
                            ->label('Urutan')
                            ->numeric()
                            ->integer()
                            ->default(fn (?FotoThumbnail $record): int => $record?->urutan ?? FotoThumbnail::nextUrutan())
                            ->minValue(1)
                            ->unique(
                                table: FotoThumbnail::class,
                                column: 'urutan',
                                ignoreRecord: true,
                            )
                            ->validationMessages([
                                'unique' => 'Nomor urutan ini sudah dipakai foto lain.',
                            ])
                            ->maxWidth('xs')
                            ->required(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}