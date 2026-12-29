<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EvenementCritique;
use App\Models\Projet;
use App\Services\TraceService;

// ÉTAPE 9 : consulter et vérifier les empreintes
class TraceController extends Controller
{
    public function index(Projet $projet)
    {
        abort_unless($projet->estVisiblePar(auth('sanctum')->user()), 404);

        return $projet->evenements()->orderBy('id_evenement')->get();
    }

    public function verifier(EvenementCritique $evenement, TraceService $trace)
    {
        abort_unless(Projet::findOrFail($evenement->id_projet)->estVisiblePar(auth('sanctum')->user()), 404);
        $recalculee = $trace->empreinte($evenement);

        return [
            'empreinte_stockee' => $evenement->empreinte_sha256,
            'empreinte_recalculee' => $recalculee,
            'donnees_intactes' => hash_equals($evenement->empreinte_sha256, $recalculee),
            'sur_la_blockchain' => $trace->presentSurChaine($recalculee),
        ];
    }
}
