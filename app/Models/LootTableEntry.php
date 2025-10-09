<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LootTableEntry extends Model
{
    protected $connection = 'eqemu';
    protected $table = 'loottable_entries';

    public $timestamps = false;

    public $incrementing = false; // Composite primary key

    protected $primaryKey = ['loottable_id', 'lootdrop_id']; // Composite key

    protected $guarded = [];

    protected $casts = [
        'loottable_id' => 'integer',
        'lootdrop_id' => 'integer',
        'multiplier' => 'integer',
        'probability' => 'integer',
        'droplimit' => 'integer',
        'mindrop' => 'integer',
        'multiplier_min' => 'integer',
    ];

    public function lootTable(): BelongsTo
    {
        return $this->belongsTo(LootTable::class, 'loottable_id');
    }

    public function lootDrop(): BelongsTo
    {
        return $this->belongsTo(LootDrop::class, 'lootdrop_id');
    }

}
