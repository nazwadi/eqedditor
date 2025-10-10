<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    protected $table = 'pets';
    protected $primaryKey = ['type', 'petpower', 'npcID'];
    public $incrementing = false;
    public $timestamps = false;

    protected $guarded = [];

    public function npc()
    {
        return $this->belongsTo(NpcType::class, 'npcID', 'id');
    }

    // Override for composite key
    protected function setKeysForSaveQuery($query)
    {
        return $query->where('type', $this->type)
            ->where('petpower', $this->petpower)
            ->where('npcID', $this->npcID);
    }
}
