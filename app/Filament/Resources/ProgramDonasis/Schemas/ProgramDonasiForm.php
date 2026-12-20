<?php

namespace App\Filament\Resources\ProgramDonasis\Schemas;

use App\Models\ProgramDonasi;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProgramDonasiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('judul')
                ->label('Nama Program')
                ->required()
                ->maxLength(255)
                ->columnSpanFull(),

            Toggle::make('is_active')
                ->label('Status Program')
                ->helperText('Hanya 1 program yang boleh aktif. Mengaktifkan ini akan otomatis menonaktifkan program lain.')
                ->default(true)
                ->inline(false)
                ->columnSpanFull(),

            TextInput::make('jumlah_kebutuhan')
                ->label('Total Kebutuhan Program')
                ->numeric()
                ->prefix('Rp')
                ->required(),

            TextInput::make('saldo_masuk_preview')
                ->label('Saldo Masuk (Otomatis)')
                ->prefix('Rp')
                ->disabled()
                ->dehydrated(false)
                ->formatStateUsing(fn (?ProgramDonasi $record): string => number_format((int) ($record?->saldo_masuk ?? 0), 0, ',', '.')),

            TextInput::make('saldo_kekurangan_preview')
                ->label('Saldo Kekurangan (Otomatis)')
                ->prefix('Rp')
                ->disabled()
                ->dehydrated(false)
                ->formatStateUsing(fn (?ProgramDonasi $record): string => number_format((int) ($record?->saldo_kekurangan ?? 0), 0, ',', '.')),

            TextInput::make('detail_program')
                ->label('Detail Program (Pisahkan dengan Koma)')
                ->placeholder('Kajian Rutin, Buka Puasa, Operasional')
                ->columnSpanFull(),

            RichEditor::make('deskripsi_program')
                ->label('Deskripsi Program')
                ->toolbarButtons([
                    ['bold', 'italic', 'underline', 'strike'],
                    ['h2', 'h3', 'alignStart', 'alignCenter', 'alignEnd'],
                    ['bulletList', 'orderedList'],
                    ['link', 'undo', 'redo'],
                ])
                ->columnSpanFull(),

            FileUpload::make('foto')
                ->label('Foto Program (1 Foto)')
                ->image()
                ->disk('public')
                ->directory('program-donasi')
                ->imagePreviewHeight('140')
                ->loadingIndicatorPosition('right')
                ->removeUploadedFileButtonPosition('right')
                ->uploadProgressIndicatorPosition('right')
                ->columnSpanFull(),

            RichEditor::make('deskripsi_lanjutan')
                ->label('Deskripsi Program Lanjutan')
                ->toolbarButtons([
                    ['bold', 'italic', 'underline', 'strike'],
                    ['h2', 'h3', 'alignStart', 'alignCenter', 'alignEnd'],
                    ['bulletList', 'orderedList'],
                    ['link', 'undo', 'redo'],
                ])
                ->columnSpanFull(),
        ]);
    }
}