<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materia extends Model
{
    protected $fillable = [
        'id',
        'name',
        'icon',
        'type',
        'tier'
    ];

    public $incrementing = false;
}
