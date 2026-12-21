<?php

namespace App\Filament\Resources\PengaturanAdmins;

use App\Filament\Resources\PengaturanAdmins\Pages\EditPengaturanAdmin;
use App\Filament\Resources\PengaturanAdmins\Schemas\PengaturanAdminForm;
use App\Models\PengaturanAdmin;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use UnitEnum;

class PengaturanAdminResource extends Resource
{
    protected static ?string $model = PengaturanAdmin::class;

    protected static string|UnitEnum|null $navigationGroup = 'Landingpage';

    protected static ?string $navigationLabel = 'Nomor WA Admin';

    protected static ?string $modelLabel = 'Nomor Telepon Admin';

    protected static ?string $pluralModelLabel = 'Nomor Telepon Admin';

    protected static ?string $recordTitleAttribute = 'no_whatsapp_admin';

    public static function form(Schema $schema): Schema
    {
        return PengaturanAdminForm::configure($schema);
    }

    public static function getPages(): array
    {
        return [
            'index' => EditPengaturanAdmin::route('/'),
        ];
    }
}