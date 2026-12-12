<?php

namespace App\Filament\Resources\ProgramDonasis;

use App\Filament\Resources\ProgramDonasis\Pages\CreateProgramDonasi;
use App\Filament\Resources\ProgramDonasis\Schemas\ProgramDonasiForm;
use App\Models\ProgramDonasi;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use UnitEnum;

class ProgramDonasiResource extends Resource
{
    protected static ?string $model = ProgramDonasi::class;

    protected static ?string $navigationLabel = 'Program Donasi';

    protected static ?string $modelLabel = 'Program Donasi';

    protected static ?string $pluralModelLabel = 'Program Donasi';

    protected static string|UnitEnum|null $navigationGroup = 'Landingpage';

    public static function form(Schema $schema): Schema
    {
        return ProgramDonasiForm::configure($schema);
    }

    public static function getPages(): array
    {
        return [
            'index' => CreateProgramDonasi::route('/'),
        ];
    }
}
