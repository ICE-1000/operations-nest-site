<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Safeguard extends Model
{
    protected $guarded = [];

    protected $casts = ['tone' => 'integer', 'is_visible' => 'boolean'];

    public const TONES = [
        1 => 'Green: runs on its own',
        2 => 'Olive: saved first',
        3 => 'Straw: asks first',
        4 => 'Ember: asks every time',
        5 => 'Coral: asks explicitly',
        6 => 'Red outline: never',
    ];
}
