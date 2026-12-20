<?php

namespace App\Filament\Resources\PendaftarDonaturTetaps\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class PendaftarDonaturTetapForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nama')
                ->label('Nama Lengkap')
                ->required()
                ->maxLength(255)
                ->columnSpanFull(),

            TextInput::make('nominal_komitmen')
                ->label('Nominal Komitmen')
                ->numeric()
                ->prefix('Rp')
                ->required(),

            TextInput::make('no_handphone')
                ->label('Nomor Handphone (WhatsApp)')
                ->tel()
                ->required()
                ->maxLength(30),

            Grid::make([
                'default' => 1,
                'sm' => 2,
            ])
                ->schema([
                    Select::make('status')
                        ->label('Status Verifikasi')
                        ->options([
                            'draft' => 'Draft',
                            'verified' => 'Terverifikasi',
                            'inactive' => 'Nonaktif',
                        ])
                        ->default('draft')
                        ->required(),

                    Toggle::make('is_active')
                        ->label('Status Aktif')
                        ->helperText('Menandai donatur tetap sebagai peserta aktif.')
                        ->default(true)
                        ->inline(false),
                ])
                ->columnSpanFull(),

            Textarea::make('alamat')
                ->label('Alamat')
                ->rows(3)
                ->columnSpanFull(),

            Textarea::make('catatan')
                ->label('Catatan')
                ->rows(3)
                ->columnSpanFull(),
        ]);
    }
}