<?php

namespace App\Filament\Resources\DonaturTetaps;

use App\Filament\Resources\DonaturTetaps\Pages\ListDonaturTetaps;
use App\Filament\Resources\DonaturTetaps\Schemas\DonaturTetapForm;
use App\Models\DonaturTetapProgram;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use UnitEnum;

class DonaturTetapResource extends Resource
{
    protected static ?string $model = DonaturTetapProgram::class;

    protected static string|UnitEnum|null $navigationGroup = 'Program Donasi';

    protected static ?string $navigationLabel = 'Daftar Donatur Tetap';

    protected static ?string $modelLabel = 'Daftar Donatur Tetap';

    protected static ?string $pluralModelLabel = 'Daftar Donatur Tetap';

    public static function form(Schema $schema): Schema
    {
        return DonaturTetapForm::configure($schema);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDonaturTetaps::route('/'),
        ];
    }
}
