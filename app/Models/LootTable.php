<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LootTable extends Model
{
    protected $connection = 'eqemu';
    protected $table = 'loottable';

    public $timestamps = false;

    protected $guarded = ['id'];

    protected $casts = [
        'mincash' => 'integer',
        'maxcash' => 'integer',
        'avgcoin' => 'integer',
        'done' => 'integer',
        'min_expansion' => 'integer',
        'max_expansion' => 'integer',
    ];

    public function entries(): HasMany
    {
        return $this->hasMany(LootTableEntry::class, 'loottable_id');
    }

    public function npcTypes(): HasMany
    {
        return $this->hasMany(NpcType::class, 'loottable_id');
    }
}
