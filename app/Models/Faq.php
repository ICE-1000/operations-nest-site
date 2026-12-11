<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $guarded = [];

    protected $casts = ['is_open' => 'boolean', 'is_visible' => 'boolean'];
}
