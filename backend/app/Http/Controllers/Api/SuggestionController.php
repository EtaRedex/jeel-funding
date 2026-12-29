<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Projet;
use App\Models\Suggestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

// ÉTAPE 8 : participation communautaire
class SuggestionController extends Controller
{
    public function index(Projet $projet)
    {
        abort_unless($projet->estVisiblePar(auth('sanctum')->user()), 404);

        return $projet->suggestions()->with('auteur:id_utilisateur,prenom')->orderByDesc('id_suggestion')->get();
    }

    public function show(Suggestion $suggestion)
    {
        abort_unless($suggestion->projet->estVisiblePar(auth('sanctum')->user()), 404);

        return $suggestion->load('auteur:id_utilisateur,prenom')->makeHidden('projet');
    }

    public function store(Request $request, Projet $projet)
    {
        abort_unless($projet->statut_projet === 'valide', 404);
        abort_if($projet->id_porteur === $request->user()->id_utilisateur, 422, 'C\'est votre propre projet.');

        $s = Suggestion::create($this->valider($request) + ['id_projet' => $projet->id_projet, 'id_auteur' => $request->user()->id_utilisateur]);

        return response()->json($s->refresh(), 201);
    }

    public function update(Request $request, Suggestion $suggestion)
    {
        $this->auteurEnAttente($request, $suggestion);
        $suggestion->update($this->valider($request));

        return $suggestion;
    }

    public function destroy(Request $request, Suggestion $suggestion)
    {
        if (! $request->user()->aRole('admin')) { // l'admin peut modérer
            $this->auteurEnAttente($request, $suggestion);
        }
        $suggestion->delete();

        return response()->noContent();
    }

    // Le porteur accepte ou refuse
    public function repondre(Request $request, Suggestion $suggestion)
    {
        Gate::authorize('gerer', $suggestion->projet);
        abort_unless($suggestion->statut_suggestion === 'en_attente', 409, 'Déjà traitée.');
        $data = $request->validate(['statut_suggestion' => 'required|in:acceptee,refusee']);
        $suggestion->update($data + ['date_reponse' => now()]);

        return $suggestion->makeHidden('projet');
    }

    private function auteurEnAttente(Request $request, Suggestion $s): void
    {
        abort_unless($s->id_auteur == $request->user()->id_utilisateur, 403);
        abort_unless($s->statut_suggestion === 'en_attente', 409, 'Déjà traitée par le porteur.');
    }

    private function valider(Request $request): array
    {
        return $request->validate([
            'type_suggestion' => 'required|in:amelioration,objectif_complementaire,autre',
            'contenu_suggestion' => 'required|string|min:10|max:3000',
        ]);
    }
}
