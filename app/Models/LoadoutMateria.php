<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoadoutMateria extends Model
{
    protected $table = 'loadout_materia';

    protected $fillable = ['gear_id', 'position', 'materia_id'];

    public function gear(): BelongsTo
    {
        return $this->belongsTo(LoadoutGear::class, 'gear_id');
    }

    public function materia(): BelongsTo
    {
        return $this->belongsTo(Materia::class, 'materia_id');
    }
}
