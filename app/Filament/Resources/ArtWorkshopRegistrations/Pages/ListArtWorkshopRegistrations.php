<?php

namespace App\Filament\Resources\ArtWorkshopRegistrations\Pages;

use App\Filament\Resources\ArtWorkshopRegistrations\ArtWorkshopRegistrationResource;
use Filament\Resources\Pages\ListRecords;

class ListArtWorkshopRegistrations extends ListRecords
{
    protected static string $resource = ArtWorkshopRegistrationResource::class;

    protected static ?string $title = 'Modulo laboratorio d’arte';
}
