<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArtWorkshopRegistration extends Model
{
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
