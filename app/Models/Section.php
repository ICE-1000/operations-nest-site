<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Arr;

class Section extends Model
{
    protected $guarded = [];

    protected $casts = ['extra' => 'array', 'is_visible' => 'boolean'];

    /** Sections whose content is a list of simple items edited under the section. */
    public const ITEM_SECTIONS = ['intro', 'privacy', 'cost', 'evidence', 'who'];

    public function items(): HasMany
    {
        return $this->hasMany(SectionItem::class)->orderBy('sort');
    }

    public function visibleItems(): HasMany
    {
        return $this->items()->where('is_visible', true)->with('source');
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_visible', true);
    }

    /** Read a value from the section's extra settings. */
    public function x(string $key, mixed $default = null): mixed
    {
        $value = Arr::get($this->extra ?? [], $key);

        return filled($value) ? $value : $default;
    }
}
