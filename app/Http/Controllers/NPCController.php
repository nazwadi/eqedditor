<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NPCController extends Controller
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
            0 => $this->viewNPC($request),
            1 => $this->editNPC($request),
            2 => $this->updateNPC($request),
            3 => $this->changeNPCFactionID($request),
//            4 => $this->changeNPCFactionIDbyID($request),
//            5 => $this->updateNPCFactionID($request),
//            6 => $this->searchNPCFactionIDs($request),
//            7 => $this->searchResultsNPCFactionIDs($request),
//            8 => $this->createNewNPCFactionID($request),
//            9 => $this->createNPCFactionID($request),
//            10 => $this->createNewNPCFactionIDName($request),
//            11 => $this->updateNPCFactionIDName($request),
//            12 => $this->searchPrimaryFaction($request),
//            13 => $this->primaryFactionSearchResults($request),
//            14 => $this->updatePrimaryFaction($request),
//            15 => $this->addFactionHitSearch($request),
//            16 => $this->factionHitSearchResults($request),
//            17 => $this->addFactionHit($request),
//            18 => $this->insertFactionHit($request),
//            19 => $this->editFactionHit($request),
//            20 => $this->updateFactionHit($request),
//            21 => $this->deleteFactionHit($request),
//            22 => $this->editMerchantID($request),
//            23 => $this->updateMerchantID($request),
//            24 => $this->deleteNPC($request),
//            25 => $this->addNPC($request),
//            26 => $this->insertNPC($request),
//            27 => $this->searchNPCs($request),
//            28 => $this->copyNPC($request),
//            33 => $this->editTintID($request),
//            34 => $this->updateTintID($request),
//            35 => $this->addTintID($request),
//            36 => $this->updateTintID($request),  // Note: Duplicate comment in original, but mapped to update
//            37 => $this->deleteTint($request),
//            38 => $this->searchNPCFactionIDsPrimary($request),
//            39 => $this->searchResultsNPCFactionIDsPrimary($request),
//            40 => $this->getNextID($request),
//            41 => $this->getNextIDResult($request),
//            42 => $this->addNPCByLevel($request),
//            43 => $this->changeNPCLevel($request),
//            44 => $this->editNPCLevel($request),
//            45 => $this->changeNPCLevelVerification($request),
//            46 => $this->changeNPCLevel($request),  // Note: Duplicate comment, but mapped accordingly
//            47 => $this->massChangeFaction($request),
//            48 => $this->changeFactionIDByName($request),
//            49 => $this->changeFactionIDByRace($request),
//            50 => $this->changeFactionByNPCName($request),
//            51 => $this->changeFactionByNPCRace($request),
//            52 => $this->changeNPCStats($request),
//            53 => $this->changeNPCByTier($request),
//            54 => $this->addNewPet($request),
//            55 => $this->addNewPet($request),  // Note: Duplicate comment, but mapped to add
//            56 => $this->getPetData($request),
//            57 => $this->deletePet($request),
//            58 => $this->editPetData($request),
//            59 => $this->updatePet($request),
//            60 => $this->addEquipmentSet($request),
//            61 => $this->addEquipmentSet($request),  // Note: Duplicate comment, but mapped to add
//            62 => $this->deleteEquipmentSet($request),
//            63 => $this->removeEquipmentSet($request),
//            64 => $this->editEquipmentSet($request),
//            65 => $this->editEquipmentSet($request),  // Note: Duplicate comment, but mapped to edit
//            66 => $this->addEquipmentSetEntry($request),
//            67 => $this->addEquipmentSetEntry($request),  // Note: Duplicate comment, but mapped to add
//            68 => $this->removeEquipmentSetEntry($request),
//            69 => $this->editEquipmentSetEntry($request),
//            70 => $this->editEquipmentSetEntry($request),  // Note: Duplicate comment, but mapped to edit
//            71 => $this->questRedirect($request),
//            72 => $this->viewEmoteSet($request),
//            73 => $this->deleteEmote($request),
//            74 => $this->editEmote($request),
//            75 => $this->updateEmote($request),
//            76 => $this->addEmote($request),
//            77 => $this->insertEmote($request),
//            78 => $this->viewEmoteList($request),
//            79 => $this->viewNPCsUsingEmoteSet($request),
//            80 => $this->addEmoteMethod($request),
//            81 => $this->createNewEmote($request),
//            82 => $this->dropEmoteSetFromNPC($request),
//            83 => $this->changeFactionOrder($request),
//            84 => $this->changeFactionOrderDown($request),
//            85 => $this->massEditOptions($request),
//            86 => $this->massStats($request),
//            87 => $this->massUpdateNPCs($request),
//            88 => $this->changeSpecialAbilities($request),
//            89 => $this->specialAbilityScript($request),
//            90 => $this->addEmoteEntry($request),
            default => $this->viewNPC($request)
        };
    }

    /**
     * @param Request $request
     * @param int $action
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    private function handlePost(Request $request, int $action)
    {
        return match($action) {
            0 => $this->viewNPC($request),
            default => $this->viewNPC($request)
        };
    }

    /**
     * Action 0: View NPC
     */
    private function viewNPC(Request $request)
    {
        $npcid = $request->get('npcid');
        $z = $request->get('z');
        $zoneid = $request->get('zoneid');

        return view('npc.default', [
            'currzone' => $request->get('z'),
        ]);
    }

    /**
     * Action 1: Edit NPC
     */
    private function editNPC(Request $request)
    {
        return view('npc.default', [
        ]);
    }

    /**
     * Action 2: Update NPC
     */
    private function updateNPC(Request $request)
    {
        return view('npc.default', [
        ]);
    }
}
