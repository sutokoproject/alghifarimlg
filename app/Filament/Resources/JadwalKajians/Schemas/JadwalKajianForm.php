<?php

namespace App\Filament\Resources\JadwalKajians\Schemas;

use App\Models\JadwalKajian;
use Closure;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;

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
                    ->live()
                    ->required(),

                Select::make('kategori')
                    ->label('Kategori Kajian')
                    ->options([
                        'subuh' => "Ba'da Subuh",
                        'maghrib' => "Ba'da Maghrib",
                    ])
                    ->live()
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
                    ->live()
                    ->columnSpanFull()
                    ->rule(function ($get, ?Model $record): Closure {
                        return function (string $attribute, mixed $value, Closure $fail) use ($get, $record): void {
                            $hari = $get('hari');
                            $kategori = $get('kategori');
                            $pekanBaru = collect(is_array($value) ? $value : [])
                                ->map(fn ($item) => (string) $item)
                                ->sort()
                                ->values();

                            if (! $hari || ! $kategori || $pekanBaru->isEmpty()) {
                                return;
                            }

                            $query = JadwalKajian::query()
                                ->where('hari', $hari)
                                ->where('kategori', $kategori);

                            if ($record?->getKey()) {
                                $query->whereKeyNot($record->getKey());
                            }

                            // Opsi A: Cek bentrok irisan pekan di hari & kategori yang sama
                            // (misal sudah ada 'full' atau 'pekan_1', lalu input 'pekan_1' lagi)
                            $existingRecords = $query->get(['id', 'pekan', 'nama_kajian']);

                            foreach ($existingRecords as $existing) {
                                $pekanLama = collect(is_array($existing->pekan) ? $existing->pekan : [])
                                    ->map(fn ($item) => (string) $item);

                                $bentrokFull = $pekanLama->contains('full') || $pekanBaru->contains('full');
                                $adaIrisan = $pekanLama->intersect($pekanBaru)->isNotEmpty();

                                if ($bentrokFull || $adaIrisan) {
                                    $fail("Jadwal pada {$hari} ({$kategori}) sudah terisi \"{$existing->nama_kajian}\".");
                                    return;
                                }
                            }
                        };
                    }),
            ]);
    }
}