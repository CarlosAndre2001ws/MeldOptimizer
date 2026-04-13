<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LoadoutGear extends Model
{
    protected $table = 'loadout_gear';

    protected $fillable = ['loadout_id', 'slot', 'item_name', 'regular_slots'];

    public function loadout(): BelongsTo
    {
        return $this->belongsTo(Loadout::class);
    }

    public function materiaSlots(): HasMany
    {
        return $this->hasMany(LoadoutMateria::class, 'gear_id')->orderBy('position');
    }
}
