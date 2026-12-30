<?php

namespace App\Filament\Resources\DonaturTetaps;

use App\Filament\Resources\DonaturTetaps\Pages\ListDonaturTetaps;
use App\Filament\Resources\DonaturTetaps\Schemas\DonaturTetapForm;
use App\Filament\Resources\DonaturTetaps\Tables\DonaturTetapsTable;
use App\Models\DonaturTetapProgram;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class DonaturTetapResource extends Resource
{
    protected static ?string $model = DonaturTetapProgram::class;

    protected static string|UnitEnum|null $navigationGroup = 'Program Donasi';

    protected static ?string $navigationLabel = 'Donatur Tetap';

    protected static ?string $modelLabel = 'Program Donatur Tetap';

    protected static ?string $pluralModelLabel = 'Program Donatur Tetap';

    protected static ?string $recordTitleAttribute = 'judul';

    public static function form(Schema $schema): Schema
    {
        return DonaturTetapForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DonaturTetapsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDonaturTetaps::route('/'),
        ];
    }
}
