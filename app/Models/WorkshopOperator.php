<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class WorkshopOperator extends Authenticatable
{
    protected $hidden = ['password'];
}
