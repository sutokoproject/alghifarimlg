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
                ->helperText('Hanya 1 program yang boleh aktif dan wajib ada yang aktif. Mengaktifkan ini akan otomatis menonaktifkan program lain.')
                ->default(true)
                ->inline(false)
                ->columnSpanFull()
                ->rules([
                    fn (?ProgramDonasi $record): \Closure => function (string $attribute, $value, \Closure $fail) use ($record): void {
                        if (! $value && $record && $record->is_active) {
                            $hasOtherActive = ProgramDonasi::query()
                                ->where('is_active', true)
                                ->where('id', '!=', $record->id)
                                ->exists();

                            if (! $hasOtherActive) {
                                $fail('Wajib ada 1 program yang aktif. Aktifkan program lain terlebih dahulu sebelum menonaktifkan program ini.');
                            }
                        }
                    },
                ]),

            TextInput::make('jumlah_kebutuhan')
                ->label('Total Kebutuhan Program')
                ->prefix('Rp')
                ->placeholder('10.000.000')
                ->required()
                ->inputMode('numeric')
                ->formatStateUsing(function ($state): string {
                    if ($state === null || $state === '') {
                        return '';
                    }

                    $digits = preg_replace('/\D/', '', (string) $state);

                    return $digits === '' ? '' : number_format((int) $digits, 0, ',', '.');
                })
                ->dehydrateStateUsing(function ($state): int {
                    return (int) preg_replace('/\D/', '', (string) ($state ?? 0));
                })
                ->rules([
                    fn (): \Closure => function (string $attribute, $value, \Closure $fail): void {
                        $digits = preg_replace('/\D/', '', (string) ($value ?? ''));

                        if ($digits === '' || ! ctype_digit($digits)) {
                            $fail('Total kebutuhan program harus berupa angka.');

                            return;
                        }

                        if ((int) $digits < 0) {
                            $fail('Total kebutuhan program tidak boleh kurang dari 0.');
                        }
                    },
                ])
                ->extraInputAttributes([
                    'x-on:input' => <<<'JS'
                        const digits = $event.target.value.replace(/\D/g, '');
                        $event.target.value = digits ? Number(digits).toLocaleString('id-ID') : '';
                    JS,
                ]),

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