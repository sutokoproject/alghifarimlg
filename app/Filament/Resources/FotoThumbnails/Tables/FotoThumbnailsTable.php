<?php

namespace App\Filament\Resources\FotoThumbnails\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class FotoThumbnailsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('no')
                    ->label('No.')
                    ->rowIndex()
                    ->visibleFrom('md')
                    ->extraAttributes(['class' => 'py-4']),

                ImageColumn::make('image_path')
                    ->label('Foto')
                    ->disk('public')
                    ->imageHeight(48)
                    ->imageWidth(84)
                    ->extraImgAttributes([
                        'class' => 'w-[76px] h-[44px] sm:w-[130px] sm:h-[75px] object-cover rounded-md max-w-none',
                    ])
                    ->extraAttributes([
                        'class' => 'py-2 sm:py-4 shrink-0',
                    ]),

                TextColumn::make('urutan')
                    ->label('Urutan')
                    ->sortable()
                    ->alignCenter()
                    ->extraAttributes([
                        'class' => 'py-4 whitespace-nowrap tabular-nums',
                    ]),

                ToggleColumn::make('is_active')
                    ->label('Status')
                    ->onColor('success')
                    ->offColor('danger')
                    ->visibleFrom('md')
                    ->extraAttributes(['class' => 'py-4']),
            ])
            ->defaultSort('urutan', 'asc')
            ->recordActions([
                EditAction::make()
                    ->label('Edit')
                    ->modal()
                    ->modalHeading('Edit Foto Thumbnail')
                    ->modalSubmitActionLabel('Simpan Perubahan')
                    ->modalWidth('xl')
                    ->extraAttributes([
                        'class' => 'thumbnail-action-btn',
                    ]),

                DeleteAction::make()
                    ->label('Hapus')
                    ->modal()
                    ->modalHeading('Hapus Foto Thumbnail')
                    ->modalDescription('Apakah kamu yakin ingin menghapus foto thumbnail ini?')
                    ->modalSubmitActionLabel('Ya, Hapus')
                    ->extraAttributes([
                        'class' => 'thumbnail-action-btn',
                    ]),
            ])
            ->actionsColumnLabel('Aksi')
            ->extraAttributes([
                'class' => 'max-w-full overflow-x-hidden',
            ]);
    }
}