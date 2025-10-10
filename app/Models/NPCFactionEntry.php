<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NPCFactionEntry extends Model
{
    protected $table = 'npc_faction_entries';
    protected $primaryKey = ['npc_faction_id', 'faction_id'];
    public $incrementing = false;
    public $timestamps = false;

    protected $guarded = [];

    public function faction()
    {
        return $this->belongsTo(FactionList::class, 'faction_id');
    }

    public function npcFaction()
    {
        return $this->belongsTo(NpcFaction::class, 'npc_faction_id');
    }

    // Override for composite key
    protected function setKeysForSaveQuery($query)
    {
        return $query->where('npc_faction_id', $this->npc_faction_id)
            ->where('faction_id', $this->faction_id);
    }
}
