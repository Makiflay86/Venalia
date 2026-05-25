<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Ubicación predefinida (ciudad) que se asigna a cada usuario.
 */
class Location extends Model
{
    protected $fillable = ['name'];

    public $timestamps = false;

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
