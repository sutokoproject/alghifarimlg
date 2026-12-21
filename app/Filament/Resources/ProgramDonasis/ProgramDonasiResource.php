<?php

namespace App\Filament\Resources\ProgramDonasis;

use App\Filament\Resources\ProgramDonasis\Pages\ListProgramDonasis;
use App\Filament\Resources\ProgramDonasis\Schemas\ProgramDonasiForm;
use App\Filament\Resources\ProgramDonasis\Tables\ProgramDonasisTable;
use App\Models\ProgramDonasi;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ProgramDonasiResource extends Resource
{
    protected static ?string $model = ProgramDonasi::class;

    protected static string|UnitEnum|null $navigationGroup = 'Program Donasi';

    protected static ?string $navigationLabel = 'Program Donasi';

    protected static ?string $modelLabel = 'Infaq Sekarang';

    protected static ?string $pluralModelLabel = 'Infaq Sekarang';

    protected static ?string $recordTitleAttribute = 'judul';

    public static function form(Schema $schema): Schema
    {
        return ProgramDonasiForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProgramDonasisTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProgramDonasis::route('/'),
        ];
    }
}