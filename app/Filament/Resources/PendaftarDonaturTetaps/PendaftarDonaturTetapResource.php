<?php

namespace App\Filament\Resources\PendaftarDonaturTetaps;

use App\Filament\Resources\PendaftarDonaturTetaps\Pages\ListPendaftarDonaturTetaps;
use App\Filament\Resources\PendaftarDonaturTetaps\Schemas\PendaftarDonaturTetapForm;
use App\Filament\Resources\PendaftarDonaturTetaps\Tables\PendaftarDonaturTetapsTable;
use App\Models\PendaftarDonaturTetap;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class PendaftarDonaturTetapResource extends Resource
{
    protected static ?string $model = PendaftarDonaturTetap::class;

    protected static string|UnitEnum|null $navigationGroup = 'Program Donasi';

    protected static ?string $navigationLabel = 'Pendaftar Donatur Tetap';

    protected static ?string $modelLabel = 'Pendaftar Donatur Tetap';

    protected static ?string $pluralModelLabel = 'Pendaftar Donatur Tetap';

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return PendaftarDonaturTetapForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PendaftarDonaturTetapsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPendaftarDonaturTetaps::route('/'),
        ];
    }
}