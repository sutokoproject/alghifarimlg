<?php

namespace App\Filament\Resources\DonasiOnlines;

use App\Filament\Resources\DonasiOnlines\Pages\ListDonasiOnlines;
use App\Filament\Resources\DonasiOnlines\Schemas\DonasiOnlineForm;
use App\Filament\Resources\DonasiOnlines\Tables\DonasiOnlinesTable;
use App\Models\DonasiOnline;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class DonasiOnlineResource extends Resource
{
    protected static ?string $model = DonasiOnline::class;

    protected static string|UnitEnum|null $navigationGroup = 'Program Donasi';

    protected static ?string $navigationLabel = 'Donasi Online';

    protected static ?string $modelLabel = 'Donasi Online';

    protected static ?string $pluralModelLabel = 'Donasi Online';

    public static function form(Schema $schema): Schema
    {
        return DonasiOnlineForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DonasiOnlinesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDonasiOnlines::route('/'),
        ];
    }
}