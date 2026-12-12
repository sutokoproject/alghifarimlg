<?php

namespace App\Filament\Resources\JadwalKajians\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class JadwalKajianForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('hari')
                    ->label('Hari')
                    ->options([
                        'senin' => 'Senin',
                        'selasa' => 'Selasa',
                        'rabu' => 'Rabu',
                        'kamis' => 'Kamis',
                        'jumat' => 'Jumat',
                        'sabtu' => 'Sabtu',
                        'ahad' => 'Ahad',
                    ])
                    ->required(),

                Select::make('kategori')
                    ->label('Kategori Kajian')
                    ->options([
                        'subuh' => "Ba'da Subuh",
                        'maghrib' => "Ba'da Maghrib",
                    ])
                    ->required(),

                TextInput::make('nama_kajian')
                    ->label('Nama Kajian')
                    ->placeholder('Masukkan nama kajian')
                    ->required()
                    ->maxLength(255),

                TextInput::make('nama_ustadz')
                    ->label('Nama Ustadz')
                    ->placeholder('Masukkan nama ustadz')
                    ->required()
                    ->maxLength(255),

                CheckboxList::make('pekan')
                    ->label('Pekan Kajian')
                    ->options([
                        'pekan_1' => 'Pekan 1',
                        'pekan_2' => 'Pekan 2',
                        'pekan_3' => 'Pekan 3',
                        'pekan_4' => 'Pekan 4',
                        'pekan_5' => 'Pekan 5',
                        'full' => 'Full',
                    ])
                    ->columns(3)
                    ->required()
                    ->minItems(1)
                    ->columnSpanFull(),
            ]);
    }
}
