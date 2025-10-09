<?php

namespace App\Http\Controllers;

use App\Models\NpcType;
use App\Models\LootTable;
use Illuminate\Http\Request;

class LootController extends Controller
{
    /**
     * Main entry point - called by EditorController
     */
    public function handle(Request $request)
    {
        $action = (int)$request->get('action', 0);

        // Route based on HTTP method
        if ($request->isMethod('post')) {
            return $this->handlePost($request, $action);
        }

        return $this->handleGet($request, $action);
    }

    /**
     * Handle GET requests
     */
    private function handleGet(Request $request, int $action)
    {
        return match($action) {
            0 => $this->viewLoottable($request),
            1 => $this->editLoottable($request),
            11 => $this->changeLoottable($request),
            49 => $this->viewGlobalLoot($request),
            55 => $this->viewGlobalLoottable($request),
            // Add more GET actions as you build them
            default => $this->viewLoottable($request)
        };
    }

    /**
     * Handle POST requests
     */
    private function handlePost(Request $request, int $action)
    {
        return match($action) {
            2 => $this->updateLoottable($request),
            // Add more POST actions as you build them
            default => redirect('/index.php?editor=loot')
        };
    }

    /**
     * Action 0: View NPC's Loottable
     */
    private function viewLoottable(Request $request)
    {
        $npcid = $request->get('npcid');
        $z = $request->get('z');
        $zoneid = $request->get('zoneid');

        // If no NPC selected, show default view
        if (!$npcid) {
            return view('loot.default');
        }

        // Load NPC with all loot relationships
        $npc = NpcType::with([
            'lootTable.entries.lootDrop.entries.item'
        ])->findOrFail($npcid);

        // Get loottable info if it exists
        $loottable_id = null;
        $loottable_name = null;
        $mincash = null;
        $maxcash = null;
        $lootdrop_count = 0;
        $lootdrops = [];

        if ($npc->lootTable) {
            $loottable_id = $npc->lootTable->id;
            $loottable_name = $npc->lootTable->name;
            $mincash = $npc->lootTable->mincash;
            $maxcash = $npc->lootTable->maxcash;
            $lootdrop_count = $npc->lootTable->entries->count();

            // Format lootdrops like old code expected
            $lootdrops = $npc->lootTable->entries->map(function($entry) {
                return [
                    'id' => $entry->lootDrop->id,
                    'name' => $entry->lootDrop->name,
                    'lootdrop_id' => $entry->lootDrop->id,
                    'multiplier' => $entry->multiplier,
                    'probability' => $entry->probability,
                    'droplimit' => $entry->droplimit,
                    'mindrop' => $entry->mindrop,
                    'multiplier_min' => $entry->multiplier_min,
                    'items' => $entry->lootDrop->entries->map(function($item) {
                        return [
                            'item_id' => $item->item_id,
                            'item_name' => $item->item->Name ?? 'Unknown Item',
                            'item_charges' => $item->item_charges,
                            'equip_item' => $item->equip_item,
                            'chance' => $item->chance,
                            'disabled_chance' => $item->disabled_chance,
                            'minlevel' => $item->minlevel,
                            'maxlevel' => $item->maxlevel,
                            'multiplier' => $item->multiplier,
                        ];
                    })->toArray()
                ];
            })->toArray();
        }

        // Get NPCs using this loottable
        $usage = null;
        if ($npc->lootTable) {
            $usage = [
                'count' => $npc->lootTable->npcTypes()->count(),
                'mobs' => $npc->lootTable->npcTypes()->select('id', 'name')->get()->toArray()
            ];
        }

        return view('loot.loottable', [
            'npc' => $npc,
            'npcid' => $npcid,
            'npc_name' => $npc->name,
            'currzone' => $z,
            'currzoneid' => $zoneid,
            'loottable_id' => $loottable_id,
            'loottable_name' => $loottable_name,
            'mincash' => $mincash,
            'maxcash' => $maxcash,
            'min_expansion' => $npc->lootTable?->min_expansion ?? -1,
            'max_expansion' => $npc->lootTable?->max_expansion ?? -1,
            'content_flags' => $npc->lootTable?->content_flags,
            'content_flags_disabled' => $npc->lootTable?->content_flags_disabled,
            'lootdrop_count' => $lootdrop_count,
            'lootdrops' => $lootdrops,
            'usage' => $usage,
        ]);
    }

    /**
     * Action 1: Edit Loottable
     */
    private function editLoottable(Request $request)
    {
        $npcid = $request->get('npcid');
        $z = $request->get('z');
        $zoneid = $request->get('zoneid');

        $npc = NpcType::with('lootTable')->findOrFail($npcid);

        return view('loot.loottable-edit', [
            'npc' => $npc,
            'npcid' => $npcid,
            'npc_name' => $npc->name,
            'currzone' => $z,
            'currzoneid' => $zoneid,
            'loottable_id' => $npc->lootTable?->id,
            'name' => $npc->lootTable?->name,
            'mincash' => $npc->lootTable?->mincash ?? 0,
            'maxcash' => $npc->lootTable?->maxcash ?? 0,
            'min_expansion' => $npc->lootTable?->min_expansion ?? -1,
            'max_expansion' => $npc->lootTable?->max_expansion ?? -1,
            'content_flags' => $npc->lootTable?->content_flags,
            'content_flags_disabled' => $npc->lootTable?->content_flags_disabled,
        ]);
    }

    /**
     * Action 2: Update Loottable
     */
    private function updateLoottable(Request $request)
    {
        $validated = $request->validate([
            'loottable_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'mincash' => 'required|integer|min:0',
            'maxcash' => 'required|integer|min:0',
            'min_expansion' => 'required|integer',
            'max_expansion' => 'required|integer',
        ]);

        $loottable = LootTable::findOrFail($validated['loottable_id']);

        $loottable->update([
            'name' => $validated['name'],
            'mincash' => $validated['mincash'],
            'maxcash' => $validated['maxcash'],
            'avgcoin' => (($validated['maxcash'] - $validated['mincash']) / 2) + $validated['mincash'],
            'min_expansion' => $validated['min_expansion'],
            'max_expansion' => $validated['max_expansion'],
            'content_flags' => $request->get('content_flags'),
            'content_flags_disabled' => $request->get('content_flags_disabled'),
        ]);

        // Redirect back to view with same parameters
        return redirect('/index.php?' . http_build_query([
                'editor' => 'loot',
                'npcid' => $request->get('npcid'),
                'z' => $request->get('z'),
                'zoneid' => $request->get('zoneid'),
            ]));
    }

    // Placeholder methods for other actions
    private function changeLoottable(Request $request)
    {
        // TODO: Implement
        return view('loot.change');
    }

    private function viewGlobalLoot(Request $request)
    {
        // TODO: Implement
        return view('loot.global');
    }

    private function viewGlobalLoottable(Request $request)
    {
        // TODO: Implement
        return view('loot.global-loottable');
    }
}
