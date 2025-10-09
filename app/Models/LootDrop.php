<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class LootDrop extends Model
{
    protected $connection = 'eqemu';
    protected $table = 'lootdrop';

    protected $timestamp = false;

    protected $guarded = ['id'];

    protected $casts = [
        'min_expansion' => 'integer',
        'max_expansion' => 'integer',
    ];

    public function entries(): HasMany
    {
        return $this->hasMany(LootDropEntry::class, 'lootdrop_id');
    }

    public function lootTables(): BelongsToMany
    {
        return $this->belongsToMany(
            LootTable::class,
            'loottable_entries',
            'lootdrop_id',
            'loottable_id',
        )->withPivot('multiplier', 'probability', 'droplimit', 'mindrop', 'multiplier_min');
    }
}
