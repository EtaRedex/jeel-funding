<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Etape;
use App\Models\MessageIa;
use App\Models\PlanGenere;
use App\Models\Projet;
use App\Models\Role;
use App\Models\SessionIa;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// ÉTAPE 10 : AI Project Architect et chatbot
class IaController extends Controller
{
    public function __construct(private AiService $ia) {}

    public function index(Request $request)
    {
        return SessionIa::where('id_utilisateur', $request->user()->id_utilisateur)->orderByDesc('id_session')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate(['type_session' => 'required|in:assistant,chatbot', 'id_projet' => 'nullable|integer|exists:projet,id_projet']);
        if (! empty($data['id_projet'])) {
            abort_unless(Projet::find($data['id_projet'])->id_porteur == $request->user()->id_utilisateur, 403);
        }

        return response()->json(SessionIa::create($data + ['id_utilisateur' => $request->user()->id_utilisateur]), 201);
    }

    public function show(Request $request, SessionIa $session)
    {
        $this->mienne($request, $session);

        return $session->load(['messages', 'plans']);
    }

    public function destroy(Request $request, SessionIa $session)
    {
        $this->mienne($request, $session);
        $session->delete(); // messages et plans en cascade

        return response()->noContent();
    }

    public function message(Request $request, SessionIa $session)
    {
        $this->mienne($request, $session);
        $data = $request->validate(['contenu_message' => 'required|string|max:4000']);

        $historique = $this->historique($session);
        $historique[] = ['role' => 'user', 'content' => $data['contenu_message']];

        // Le chatbot reçoit les campagnes publiques actives pour répondre avec des données réelles
        $projets = $session->type_session === 'chatbot'
            ? Projet::where('statut_projet', 'valide')->whereHas('campagne', fn ($q) => $q->where('statut_campagne', 'active'))
                ->limit(50)->get(['id_projet', 'titre', 'localisation', 'objectif_financier', 'date_limite'])->toArray()
            : [];

        $reponse = $this->ia->chat($session->type_session, $historique, $projets);

        $messages = DB::transaction(fn () => [
            MessageIa::create(['emetteur' => 'utilisateur', 'contenu_message' => $data['contenu_message'], 'id_session' => $session->id_session]),
            MessageIa::create(['emetteur' => 'assistant', 'contenu_message' => $reponse, 'id_session' => $session->id_session]),
        ]);

        return response()->json($messages, 201);
    }

    public function generer(Request $request, SessionIa $session)
    {
        $this->mienne($request, $session);
        abort_unless($session->type_session === 'assistant', 422, 'Réservé à l\'assistant de conception.');
        abort_unless($session->messages()->exists(), 422, 'Décrivez d\'abord votre idée.');

        $plan = $this->ia->plan($this->historique($session));

        return response()->json(PlanGenere::create([
            'contenu_plan' => json_encode($plan, JSON_UNESCAPED_UNICODE), 'id_session' => $session->id_session,
        ])->refresh(), 201);
    }

    // L'utilisateur modifie la proposition...
    public function modifierPlan(Request $request, PlanGenere $plan)
    {
        $this->planModifiable($request, $plan);
        $data = $request->validate(['contenu_plan' => 'required|json|max:60000']);
        $plan->update($data + ['statut_plan' => 'modifie']);

        return $plan->makeHidden('session');
    }

    // ...puis la valide. Avec id_categorie, un projet brouillon et ses étapes sont créés.
    public function validerPlan(Request $request, PlanGenere $plan)
    {
        $this->planModifiable($request, $plan);
        $data = $request->validate(['id_categorie' => 'nullable|integer|exists:categorie,id_categorie']);
        $contenu = json_decode($plan->contenu_plan, true) ?: [];
        $user = $request->user();

        $projet = DB::transaction(function () use ($plan, $data, $contenu, $user) {
            $plan->update(['statut_plan' => 'valide', 'date_validation' => now()]);
            if (empty($data['id_categorie'])) {
                return null;
            }
            $projet = new Projet([
                'titre' => mb_substr($contenu['titre'] ?? 'Nouveau projet', 0, 150),
                'description' => $contenu['description'] ?? null,
                'budget_previsionnel' => is_numeric($contenu['budget_total'] ?? null) ? $contenu['budget_total'] : null,
                'id_categorie' => $data['id_categorie'],
            ]);
            $projet->id_porteur = $user->id_utilisateur;
            $projet->save();
            foreach (array_values($contenu['etapes'] ?? []) as $i => $e) {
                Etape::create([
                    'id_projet' => $projet->id_projet, 'num_etape' => $i + 1,
                    'titre_etape' => mb_substr($e['titre'] ?? 'Étape '.($i + 1), 0, 150),
                    'description_etape' => $e['description'] ?? null,
                    'budget_etape' => is_numeric($e['budget'] ?? null) ? $e['budget'] : null,
                ]);
            }
            $plan->session->update(['id_projet' => $projet->id_projet]);
            $user->roles()->syncWithoutDetaching([Role::where('libelle_role', 'porteur')->value('id_role')]);

            return $projet->refresh();
        });

        return ['plan' => $plan->makeHidden('session'), 'projet' => $projet];
    }

    private function historique(SessionIa $session): array
    {
        return $session->messages()->get()->map(fn ($m) => [
            'role' => $m->emetteur === 'assistant' ? 'assistant' : 'user', 'content' => $m->contenu_message,
        ])->all();
    }

    private function mienne(Request $request, SessionIa $session): void
    {
        abort_unless($session->id_utilisateur == $request->user()->id_utilisateur, 404);
    }

    private function planModifiable(Request $request, PlanGenere $plan): void
    {
        $this->mienne($request, $plan->session);
        abort_if($plan->statut_plan === 'valide', 409, 'Plan déjà validé.');
    }
}
