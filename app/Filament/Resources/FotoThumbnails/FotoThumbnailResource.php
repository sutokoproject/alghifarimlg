<?php

namespace App\Filament\Resources\FotoThumbnails;

use App\Filament\Resources\FotoThumbnails\Pages\ListFotoThumbnails;
use App\Filament\Resources\FotoThumbnails\Schemas\FotoThumbnailForm;
use App\Filament\Resources\FotoThumbnails\Tables\FotoThumbnailsTable;
use App\Models\FotoThumbnail;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class FotoThumbnailResource extends Resource
{
    protected static ?string $model = FotoThumbnail::class;

    protected static string|UnitEnum|null $navigationGroup = 'Kajian & Event';

    protected static ?string $navigationLabel = 'Foto Thumbnail';

    protected static ?string $modelLabel = 'Foto Thumbnail';

    protected static ?string $pluralModelLabel = 'Foto Thumbnail';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return FotoThumbnailForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FotoThumbnailsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFotoThumbnails::route('/'),
        ];
    }
}