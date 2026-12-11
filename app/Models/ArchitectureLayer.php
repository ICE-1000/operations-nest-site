<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArchitectureLayer extends Model
{
    protected $guarded = [];

    protected $casts = ['chips' => 'array', 'is_core' => 'boolean'];
}
