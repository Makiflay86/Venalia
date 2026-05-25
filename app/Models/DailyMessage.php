<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Mensaje del día mostrado en la tienda, asociado a una fecha concreta.
 */
class DailyMessage extends Model
{
    protected $fillable = ['message', 'date'];
}
