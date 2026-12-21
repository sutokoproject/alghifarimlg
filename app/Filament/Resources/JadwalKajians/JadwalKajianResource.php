<?php

namespace App\Filament\Resources\JadwalKajians;

use App\Filament\Resources\JadwalKajians\Pages\ListJadwalKajians;
use App\Filament\Resources\JadwalKajians\Schemas\JadwalKajianForm;
use App\Filament\Resources\JadwalKajians\Tables\JadwalKajiansTable;
use App\Models\JadwalKajian;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class JadwalKajianResource extends Resource
{
    protected static ?string $model = JadwalKajian::class;

    protected static string|UnitEnum|null $navigationGroup = 'Kajian & Event';

    protected static ?string $navigationLabel = 'Jadwal Kajian';

    protected static ?string $modelLabel = 'Jadwal Kajian';

    protected static ?string $pluralModelLabel = 'Jadwal Kajian';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return JadwalKajianForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JadwalKajiansTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListJadwalKajians::route('/'),
        ];
    }
}
