<?php

namespace App\Filament\Resources\HeroSliders\Pages;

use App\Filament\Resources\HeroSliders\HeroSliderResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHeroSliders extends ListRecords
{
    protected static string $resource = HeroSliderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Slider')
                ->icon('heroicon-o-plus')
                ->modalHeading('Tambah Slider Hero')
                ->modalSubmitActionLabel('Simpan')
                ->modalWidth('xl'),
        ];
    }
}
