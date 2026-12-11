<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusItem extends Model
{
    protected $guarded = [];

    public const TONES = ['pass' => 'Green', 'sim' => 'Straw', 'neutral' => 'Grey', 'fail' => 'Red'];
}
