<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Etape;
use App\Models\Projet;
use App\Services\TraceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

// ÉTAPE 3 : CRUD des étapes de réalisation (clé composée id_projet + num_etape)
class EtapeController extends Controller
{
    public function index(Projet $projet)
    {
        abort_unless($projet->estVisiblePar(auth('sanctum')->user()), 404);

        return $projet->etapes;
    }

    public function show(Projet $projet, int $num)
    {
        abort_unless($projet->estVisiblePar(auth('sanctum')->user()), 404);

        return $this->trouver($projet, $num);
    }

    public function store(Request $request, Projet $projet)
    {
        $this->planModifiable($projet);
        $data = $request->validate($this->regles(true));

        $etape = DB::transaction(function () use ($projet, $data) {
            Projet::lockForUpdate()->find($projet->id_projet); // évite deux numéros identiques

            return Etape::create($data + [
                'id_projet' => $projet->id_projet,
                'num_etape' => (int) $projet->etapes()->max('num_etape') + 1,
            ]);
        });

        return response()->json($this->trouver($projet, $etape->num_etape), 201);
    }

    public function update(Request $request, Projet $projet, int $num)
    {
        Gate::authorize('gerer', $projet);
        $etape = $this->trouver($projet, $num);
        abort_if($etape->statut_etape === 'validee', 409, 'Étape validée : non modifiable.');

        if ($projet->statut_projet === 'valide') {
            // Après validation du projet, on ne change que l'avancement : prevue -> en_cours
            $data = $request->validate(['statut_etape' => 'required|in:en_cours']);
        } else {
            $this->planModifiable($projet);
            $data = $request->validate($this->regles(false));
        }
        $etape->update($data);

        return $etape;
    }

    public function destroy(Projet $projet, int $num)
    {
        $this->planModifiable($projet);
        $etape = $this->trouver($projet, $num);
        abort_if($etape->rapports()->exists(), 409, 'Cette étape a des rapports.');
        $etape->delete();

        return response()->noContent();
    }

    // Admin : en_cours/prevue -> validee (au moins un rapport publié)
    public function valider(Projet $projet, int $num, TraceService $trace)
    {
        $etape = $this->trouver($projet, $num);
        abort_unless($projet->statut_projet === 'valide', 409, 'Projet non validé.');
        abort_if($etape->statut_etape === 'validee', 409, 'Étape déjà validée.');
        abort_unless($etape->rapports()->exists(), 422, 'Au moins un rapport est requis.');

        $etape->update(['statut_etape' => 'validee']);
        $trace->tracer('validation_etape', $projet->id_projet, numEtape: $num);

        return $etape;
    }

    private function trouver(Projet $projet, int $num): Etape
    {
        return Etape::where('id_projet', $projet->id_projet)->where('num_etape', $num)->firstOrFail();
    }

    private function planModifiable(Projet $projet): void
    {
        Gate::authorize('gerer', $projet);
        abort_unless(in_array($projet->statut_projet, ['brouillon', 'rejete']), 409, 'Le plan ne peut plus être modifié.');
    }

    private function regles(bool $creation): array
    {
        return [
            'titre_etape' => ($creation ? 'required' : 'sometimes|required').'|string|max:150',
            'description_etape' => 'nullable|string|max:5000',
            'budget_etape' => 'nullable|numeric|min:0|max:9999999999',
            'date_prevue' => 'nullable|date_format:Y-m-d',
        ];
    }
}
