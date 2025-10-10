<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NPCFaction extends Model
{
    protected $table = 'npc_faction';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $guarded = [];

    public function entries()
    {
        return $this->hasMany(NpcFactionEntry::class, 'npc_faction_id');
    }

    public function primaryFaction()
    {
        return $this->belongsTo(FactionList::class, 'primaryfaction');
    }
}
