<?php

namespace App\Filament\Resources\ArtWorkshopRegistrations\Pages;

use App\Filament\Resources\ArtWorkshopRegistrations\ArtWorkshopRegistrationResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;

class ListArtWorkshopRegistrations extends ListRecords
{
    protected static string $resource = ArtWorkshopRegistrationResource::class;

    protected static ?string $title = 'Modulo laboratorio d’arte';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('pdf')->label('Scarica PDF')->url(route('workshop-office.pdf')),
            Action::make('excel')->label('Scarica Excel')->url(route('workshop-office.download')),
        ];
    }
}
