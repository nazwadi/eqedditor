<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    protected $connection = 'eqemu';
    protected $table = 'items';

    public $timestamps = false;

    public $incrementing = false; // ID is not auto-increment

    protected $guarded = [];

    protected $casts = [
        'id' => 'integer',
        'minstatus' => 'integer',
        'aagi' => 'integer',
        'ac' => 'integer',
        'acha' => 'integer',
        'adex' => 'integer',
        'aint' => 'integer',
        'asta' => 'integer',
        'astr' => 'integer',
        'awis' => 'integer',
        'bagsize' => 'integer',
        'bagslots' => 'integer',
        'bagtype' => 'integer',
        'bagwr' => 'integer',
        'banedmgamt' => 'integer',
        'banedmgbody' => 'integer',
        'banedmgrace' => 'integer',
        'bardtype' => 'integer',
        'bardvalue' => 'integer',
        'book' => 'integer',
        'casttime' => 'integer',
        'casttime_' => 'integer',
        'classes' => 'integer',
        'color' => 'integer',
        'price' => 'integer',
        'cr' => 'integer',
        'damage' => 'integer',
        'deity' => 'integer',
        'delay' => 'integer',
        'dr' => 'integer',
        'clicktype' => 'integer',
        'clicklevel2' => 'integer',
        'elemdmgtype' => 'integer',
        'elemdmgamt' => 'integer',
        'hp' => 'integer',
        'icon' => 'integer',
        'itemclass' => 'integer',
        'itemtype' => 'integer',
        'light' => 'integer',
        'magic' => 'integer',
        'mana' => 'integer',
        'material' => 'integer',
        'maxcharges' => 'integer',
        'mr' => 'integer',
        'nodrop' => 'integer',
        'norent' => 'integer',
        'pr' => 'integer',
        'fr' => 'integer',
        'procrate' => 'integer',
        'races' => 'integer',
        'range' => 'integer',
        'reclevel' => 'integer',
        'recskill' => 'integer',
        'reqlevel' => 'integer',
        'sellrate' => 'float',
        'size' => 'integer',
        'skillmodtype' => 'integer',
        'skillmodvalue' => 'integer',
        'slots' => 'integer',
        'clickeffect' => 'integer',
        'tradeskills' => 'integer',
        'weight' => 'integer',
        'booktype' => 'integer',
        'recastdelay' => 'integer',
        'recasttype' => 'integer',
        'stacksize' => 'integer',
        'stackable' => 'integer',
        'proceffect' => 'integer',
        'proctype' => 'integer',
        'proclevel2' => 'integer',
        'proclevel' => 'integer',
        'worneffect' => 'integer',
        'worntype' => 'integer',
        'wornlevel2' => 'integer',
        'wornlevel' => 'integer',
        'focuseffect' => 'integer',
        'focustype' => 'integer',
        'focuslevel2' => 'integer',
        'focuslevel' => 'integer',
        'scrolleffect' => 'integer',
        'scrolltype' => 'integer',
        'scrolllevel2' => 'integer',
        'scrolllevel' => 'integer',
        'questitemflag' => 'integer',
        'bardeffect' => 'integer',
        'bardeffecttype' => 'integer',
        'bardlevel2' => 'integer',
        'bardlevel' => 'integer',
        'gmflag' => 'integer',
        'soulbound' => 'integer',
        'updated' => 'datetime',
        'serialized' => 'datetime',
        'verified' => 'datetime',
    ];

    public function lootDropEntries(): HasMany
    {
        return $this->hasMany(LootDropEntry::class, 'item_id');
    }
}
