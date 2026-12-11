<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Capability extends Model
{
    protected $guarded = [];

    protected $casts = ['bullets' => 'array', 'show_in_strip' => 'boolean', 'is_visible' => 'boolean'];
}
