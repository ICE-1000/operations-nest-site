<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Principle extends Model
{
    protected $guarded = [];

    protected $casts = ['is_visible' => 'boolean'];

    public function source(): BelongsTo
    {
        return $this->belongsTo(Source::class);
    }
}
