<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LootDropEntry extends Model
{
    protected $connection = 'eqemu';
    protected $table = 'lootdrop_entries';

    public $timestamps = false;

    public $incrementing = false;

    protected $primaryKey = ['lootdrop_id', 'item_id'];

    protected $guarded = [];

    protected $casts = [
        'lootdrop_id' => 'integer',
        'item_id' => 'integer',
        'item_charges' => 'integer',
        'equip_item' => 'integer',
        'chance' => 'float',
        'minlevel' => 'integer',
        'maxlevel' => 'integer',
        'multiplier' => 'integer',
        'disabled_chance'=> 'float',
        'min_expansion' => 'integer',
        'max_expansion' => 'integer',
    ];

    public function lootdrop(): BelongsTo
    {
        return $this->belongsTo(LootDrop::class, 'lootdrop_id');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}
