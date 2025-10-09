<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NpcType extends Model
{
    protected $connection = 'eqemu';
    protected $table = 'npc_types';

    public $timestamps = false;

    protected $guarded = ['id'];

    protected $casts = [
        'level' => 'integer',
        'race' => 'integer',
        'class' => 'integer',
        'bodytype' => 'integer',
        'hp' => 'integer',
        'mana' => 'integer',
        'gender' => 'integer',
        'texture' => 'integer',
        'helmtexture' => 'integer',
        'size' => 'float',
        'hp_regen_rate' => 'integer',
        'mana_regen_rate' => 'integer',
        'loottable_id' => 'integer',
        'merchant_id' => 'integer',
        'npc_spells_id' => 'integer',
        'npc_spells_effects_id' => 'integer',
        'npc_faction_id' => 'integer',
        'mindmg' => 'integer',
        'maxdmg' => 'integer',
        'attack_count' => 'integer',
        'aggroradius' => 'integer',
        'assistradius' => 'integer',
        'runspeed' => 'float',
        'MR' => 'integer',
        'CR' => 'integer',
        'DR' => 'integer',
        'FR' => 'integer',
        'PR' => 'integer',
        'AC' => 'integer',
        'ATK' => 'integer',
        'Accuracy' => 'integer',
        'spellscale' => 'float',
        'healscale' => 'float',
        'walkspeed' => 'float',
        'ignore_distance' => 'float',
        'qglobal' => 'boolean',
        'underwater' => 'boolean',
        'isquest' => 'boolean',
        'raid_target' => 'boolean',
    ];

    public function lootTable(): BelongsTo
    {
        return $this->belongsTo(LootTable::class, 'loottable_id');
    }

    public function zone()
    {
        return $this->belongsTo(Zone::class, 'zoneid');
    }
    public function faction()
    {
        return $this->belongsTo(NpcFaction::class, 'npc_faction_id');
    }
    public function factionEntries()
    {
        return $this->hasMany(NpcFactionEntry::class, 'npc_faction_id', 'npc_faction_id');
    }

    public function pet()
    {
        return $this->hasOne(Pet::class, 'npcID', 'id');
    }

    public function emotes()
    {
        return $this->hasMany(NpcEmote::class, 'emoteid', 'emoteid');
    }

    // Accessor for computed fields (e.g., see_invis_text from legacy code)
    public function getSeeInvisTextAttribute()
    {
        return $this->see_invis ? 'Yes' : 'No'; // Replace with your legacy logic
    }
}
