<?php

namespace App\Filament\Resources\DonaturTetaps\Pages;

use App\Filament\Resources\DonaturTetaps\DonaturTetapResource;
use Filament\Resources\Pages\ListRecords;

class ListDonaturTetaps extends ListRecords
{
    protected static string $resource = DonaturTetapResource::class;

    protected static ?string $title = 'Daftar Donatur Tetap';
}
