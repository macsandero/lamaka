<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArtWorkshopRegistration extends Model
{
    public const OFFICE_COLUMNS = ['Ricevuta', 'Nome', 'Cognome', 'Telefono', 'Email', 'Partecipazione', 'Collaborazione', 'Messaggio'];

    public function officeValues(): array
    {
        return [
            $this->created_at->timezone('Europe/Rome')->format('d/m/Y H:i'),
            $this->first_name,
            $this->last_name,
            $this->phone ?? '',
            $this->email ?? '',
            $this->interested_in_participating ? 'Sì' : 'No',
            $this->available_to_collaborate ? 'Sì' : 'No',
            $this->message ?? '',
        ];
    }

    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'email',
        'interested_in_participating',
        'available_to_collaborate',
        'message',
    ];

    protected function casts(): array
    {
        return [
            'interested_in_participating' => 'boolean',
            'available_to_collaborate' => 'boolean',
        ];
    }
}
