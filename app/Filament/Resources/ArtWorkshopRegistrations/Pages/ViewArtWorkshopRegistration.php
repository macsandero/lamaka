<?php

namespace App\Filament\Resources\ArtWorkshopRegistrations\Pages;

use App\Filament\Resources\ArtWorkshopRegistrations\ArtWorkshopRegistrationResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;

class ViewArtWorkshopRegistration extends ViewRecord
{
    protected static string $resource = ArtWorkshopRegistrationResource::class;

    protected static ?string $title = 'Registrazione al laboratorio d’arte';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('pdf')->label('Scarica PDF')->url(route('workshop-office.record-pdf', $this->getRecord())),
        ];
    }
}
