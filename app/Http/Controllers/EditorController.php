<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EditorController extends Controller
{
    public function route(Request $request)
    {
        $editor = $request->get('editor');

        return match ($editor) {
            'loot' => app(LootController::class)->handle($request),
            'npc' => app(NPCController::class)->handle($request),
            'npcmultiedit' => app(NPCMultiEditController::class)->handle($request),
            'spawn' => app(SpawnController::class)->handle($request),
            'merchant' => app(MerchantController::class)->handle($request),
            'faction' => app(FactionController::class)->handle($request),
            'spellset' => app(SpellsetController::class)->handle($request),
            'tradeskill' => app(TradeskillController::class)->handle($request),
            'zone' => app(ZoneController::class)->handle($request),
            'misc' => app(MiscController::class)->handle($request),
            'server' => app(ServerController::class)->handle($request),
            'items' => app(ItemsController::class)->handle($request),
            'player' => app(PlayerController::class)->handle($request),
            'spells' => app(SpellsController::class)->handle($request),
            'spellops' => app(SpellopsController::class)->handle($request),
            'account' => app(AccountController::class)->handle($request),
            'guild' => app(GuildController::class)->handle($request),
            'aa' => app(AaController::class)->handle($request),
            'qglobal' => app(QglobalController::class)->handle($request),
            'util' => app(UtilController::class)->handle($request),
            'quest' => app(QuestController::class)->handle($request),
            'inv' => app(InventoryController::class)->handle($request),
            'keys' => app(KeysController::class)->handle($request),
            'content' => app(ContentController::class)->handle($request),
            'databuckets' => app(DatabucketsController::class)->handle($request),
            default => view('welcome')
        };
    }
}
