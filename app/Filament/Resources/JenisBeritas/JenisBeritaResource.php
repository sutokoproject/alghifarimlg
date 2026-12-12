<?php

namespace App\Filament\Resources\JenisBeritas;

use App\Filament\Resources\JenisBeritas\Pages\ListJenisBeritas;
use App\Filament\Resources\JenisBeritas\Schemas\JenisBeritaForm;
use App\Filament\Resources\JenisBeritas\Tables\JenisBeritasTable;
use App\Models\JenisBerita;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class JenisBeritaResource extends Resource
{
    protected static ?string $model = JenisBerita::class;

    protected static string|UnitEnum|null $navigationGroup = 'Berita';

    protected static ?string $navigationLabel = 'Jenis Berita';

    protected static ?string $modelLabel = 'Jenis Berita';

    protected static ?string $pluralModelLabel = 'Jenis Berita';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return JenisBeritaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JenisBeritasTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListJenisBeritas::route('/'),
        ];
    }
}