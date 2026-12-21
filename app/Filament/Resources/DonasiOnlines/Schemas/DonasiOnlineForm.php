<?php

namespace App\Filament\Resources\DonasiOnlines\Schemas;

use App\Models\PendaftarDonaturTetap;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class DonasiOnlineForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('donatur_tetap_id')
                ->label('Ambil dari Donatur Tetap (Opsional)')
                ->placeholder('Ketik atau pilih donatur tetap...')
                ->options(fn (): array => PendaftarDonaturTetap::query()
                    ->where('is_active', true)
                    ->where('status', 'verified')
                    ->orderBy('nama')
                    ->get()
                    ->mapWithKeys(fn (PendaftarDonaturTetap $donatur): array => [
                        $donatur->id => "{$donatur->nama} — Rp " . number_format((int) $donatur->nominal_komitmen, 0, ',', '.'),
                    ])
                    ->all())
                ->searchable()
                ->preload()
                ->live()
                ->dehydrated(false)
                ->afterStateUpdated(function (?string $state, Set $set): void {
                    if (blank($state)) {
                        return;
                    }

                    $donatur = PendaftarDonaturTetap::query()
                        ->where('is_active', true)
                        ->where('status', 'verified')
                        ->find($state);

                    if (! $donatur) {
                        return;
                    }

                    $set('nama', $donatur->nama);
                    $set('no_handphone', $donatur->no_handphone);
                    $set('alamat', $donatur->alamat);

                    if ((int) $donatur->nominal_komitmen > 0) {
                        $set(
                            'nominal_donasi',
                            number_format((int) $donatur->nominal_komitmen, 0, ',', '.')
                        );
                    }
                })
                ->helperText('Kosongkan jika input donatur manual. Hanya menampilkan donatur tetap yang sudah terverifikasi.')
                ->columnSpanFull(),

            TextInput::make('nama')
                ->label('Nama Lengkap')
                ->placeholder('Fulan....')
                ->required()
                ->maxLength(255)
                ->columnSpanFull(),

            TextInput::make('no_handphone')
                ->label('Nomor handphone (WhatsApp)')
                ->placeholder('08xxxxx...')
                ->required()
                ->maxLength(30)
                ->columnSpanFull(),

            TextInput::make('alamat')
                ->label('Alamat (Opsional)')
                ->placeholder('Griya Shanya....')
                ->maxLength(255)
                ->columnSpanFull(),

            TextInput::make('nominal_donasi')
                ->label('Nominal Donasi')
                ->placeholder('Misal 1.000.000')
                ->prefix('Rp')
                ->required()
                ->extraInputAttributes([
                    'inputmode' => 'numeric',
                    'x-on:input' => <<<'JS'
                        const digits = $event.target.value.replace(/\D/g, '');
                        $event.target.value = digits ? Number(digits).toLocaleString('id-ID') : '';
                    JS,
                ])
                ->formatStateUsing(fn ($state): string => filled($state)
                    ? number_format((int) preg_replace('/\D/', '', (string) $state), 0, ',', '.')
                    : ''
                )
                ->dehydrateStateUsing(fn ($state): int => (int) preg_replace('/\D/', '', (string) $state))
                ->rules([
                    'regex:/^[0-9.]+$/',
                ])
                ->columnSpanFull(),

            Grid::make(2)
                ->columnSpanFull()
                ->schema([
                    DatePicker::make('tanggal')
                        ->label('Tanggal')
                        ->default(now()->toDateString())
                        ->native(false)
                        ->displayFormat('d/m/Y')
                        ->required(),

                    Select::make('status')
                        ->label('Status')
                        ->options([
                            'draft' => 'Draft',
                            'done' => 'Done',
                        ])
                        ->default('draft')
                        ->required(),
                ]),

            Toggle::make('sembunyikan_nama')
                ->label('Sembunyikan Nama Saya')
                ->helperText('Tampil sebagai "Hamba Allah" di daftar donatur')
                ->default(false)
                ->columnSpanFull(),
        ]);
    }
}