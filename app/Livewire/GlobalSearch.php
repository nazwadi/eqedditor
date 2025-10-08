<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\NpcType;
use App\Models\Item;

class GlobalSearch extends Component
{
    public $search = '';
    public $searchResults = [];

    public function updatedSearch()
    {
        if (strlen($this->search) < 2) {
            $this->searchResults = [];
            return;
        }

        $this->searchResults = [
            'npcs' => NpcType::where('name', 'LIKE', "%{$this->search}%")->limit(5)->get(),
            'items' => Item::where('Name', 'LIKE', "%{$this->search}%")->limit(5)->get(),
        ];
    }

    public function render()
    {
        return view('livewire.global-search');
    }
}
