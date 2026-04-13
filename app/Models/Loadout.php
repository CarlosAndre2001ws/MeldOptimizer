<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loadout extends Model
{
    protected $fillable = ['name', 'server'];

    public function gear(): HasMany
    {
        return $this->hasMany(LoadoutGear::class);
    }
}
