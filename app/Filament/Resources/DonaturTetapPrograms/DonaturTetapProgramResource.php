<?php

namespace App\Filament\Resources\DonaturTetapPrograms;

use App\Filament\Resources\DonaturTetapPrograms\Pages\ManageDonaturTetapProgram;
use App\Filament\Resources\DonaturTetapPrograms\Schemas\DonaturTetapProgramForm;
use App\Filament\Resources\DonaturTetapPrograms\Tables\DonaturTetapProgramsTable;
use App\Models\DonaturTetapProgram;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class DonaturTetapProgramResource extends Resource
{
    protected static ?string $model = DonaturTetapProgram::class;

    protected static string|UnitEnum|null $navigationGroup = 'Program Donasi';

    protected static ?string $navigationLabel = 'Daftar Donatur Tetap';

    protected static ?string $modelLabel = 'Daftar Donatur Tetap';

    protected static ?string $pluralModelLabel = 'Daftar Donatur Tetap';

    public static function form(Schema $schema): Schema
    {
        return DonaturTetapProgramForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DonaturTetapProgramsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageDonaturTetapProgram::route('/'),
        ];
    }
}