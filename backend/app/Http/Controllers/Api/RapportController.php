<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Etape;
use App\Models\Projet;
use App\Models\Rapport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

// ÉTAPE 7 : suivi d'impact - CRUD des rapports d'avancement
class RapportController extends Controller
{
    public function index(Projet $projet)
    {
        abort_unless($projet->estVisiblePar(auth('sanctum')->user()), 404);

        return $projet->rapports()->with('documents')->orderByDesc('id_rapport')->get();
    }

    public function show(Rapport $rapport)
    {
        abort_unless(Projet::findOrFail($rapport->id_projet)->estVisiblePar(auth('sanctum')->user()), 404);

        return $rapport->load('documents');
    }

    public function store(Request $request, Projet $projet)
    {
        Gate::authorize('gerer', $projet);
        abort_unless($projet->statut_projet === 'valide', 409, 'Rapports possibles après validation du projet.');
        $data = $request->validate([
            'num_etape' => 'required|integer',
            'titre_rapport' => 'required|string|max:150',
            'contenu_rapport' => 'required|string|max:20000',
        ]);
        $this->etapeOuverte($projet->id_projet, $data['num_etape']);

        return response()->json(Rapport::create($data + ['id_projet' => $projet->id_projet]), 201);
    }

    public function update(Request $request, Rapport $rapport)
    {
        Gate::authorize('gerer', Projet::findOrFail($rapport->id_projet));
        $this->etapeOuverte($rapport->id_projet, $rapport->num_etape);
        $rapport->update($request->validate([
            'titre_rapport' => 'sometimes|required|string|max:150',
            'contenu_rapport' => 'sometimes|required|string|max:20000',
        ]));

        return $rapport;
    }

    public function destroy(Rapport $rapport)
    {
        Gate::authorize('gerer', Projet::findOrFail($rapport->id_projet));
        $this->etapeOuverte($rapport->id_projet, $rapport->num_etape);
        $rapport->documents()->update(['id_rapport' => null]);
        $rapport->delete();

        return response()->noContent();
    }

    // Une étape validée (tracée sur la blockchain) est figée
    private function etapeOuverte(int $idProjet, int $num): void
    {
        $etape = Etape::where('id_projet', $idProjet)->where('num_etape', $num)->firstOrFail();
        abort_if($etape->statut_etape === 'validee', 409, 'Étape déjà validée.');
    }
}
