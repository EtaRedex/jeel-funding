<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HistoriqueModification;
use App\Models\Projet;
use App\Services\EvaluationService;
use App\Services\TraceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

// ÉTAPE 2 : CRUD des projets + recherche, filtres et tri
class ProjetController extends Controller
{
    // READ (liste publique)
    public function index(Request $request)
    {
        $f = $request->validate([
            'search' => 'nullable|string|max:100',
            'categorie' => 'nullable|integer',
            'localisation' => 'nullable|string|max:100',
            'objectif_min' => 'nullable|numeric',
            'objectif_max' => 'nullable|numeric',
            'etat' => 'nullable|in:active,reussie,echouee',
            'tri' => 'nullable|in:recent,objectif,collecte,echeance',
            'par_page' => 'nullable|integer|min:1|max:100',
        ]);

        $q = $this->requeteAvecTotaux()->where('statut_projet', 'valide');

        if (! empty($f['search'])) {
            $mot = '%'.$f['search'].'%';
            $q->where(fn ($w) => $w->where('titre', 'like', $mot)->orWhere('description', 'like', $mot));
        }
        $q->when($f['categorie'] ?? null, fn ($w, $v) => $w->where('id_categorie', $v))
            ->when($f['localisation'] ?? null, fn ($w, $v) => $w->where('localisation', 'like', "%$v%"))
            ->when($f['objectif_min'] ?? null, fn ($w, $v) => $w->where('objectif_financier', '>=', $v))
            ->when($f['objectif_max'] ?? null, fn ($w, $v) => $w->where('objectif_financier', '<=', $v))
            ->when($f['etat'] ?? null, fn ($w, $v) => $w->whereHas('campagne', fn ($c) => $c->where('statut_campagne', $v)));

        match ($f['tri'] ?? 'recent') {
            'objectif' => $q->orderByDesc('objectif_financier'),
            'echeance' => $q->orderBy('date_limite'),
            'collecte' => $q->orderByDesc(DB::table('contribution')
                ->join('campagne', 'campagne.id_campagne', '=', 'contribution.id_campagne')
                ->whereColumn('campagne.id_projet', 'projet.id_projet')
                ->where('statut_contribution', 'confirmee')
                ->selectRaw('COALESCE(SUM(montant), 0)')),
            default => $q->orderByDesc('date_creation')->orderByDesc('id_projet'),
        };

        return $q->paginate($f['par_page'] ?? 12)->through(fn ($p) => $this->presenter($p));
    }

    // READ (mes projets)
    public function mine(Request $request)
    {
        return $this->requeteAvecTotaux()->where('id_porteur', $request->user()->id_utilisateur)
            ->orderByDesc('id_projet')->get()->map(fn ($p) => $this->presenter($p));
    }

    // READ (détail)
    public function show(Projet $projet)
    {
        $user = auth('sanctum')->user();
        abort_unless($projet->estVisiblePar($user), 404);

        $p = $this->requeteAvecTotaux()->with(['etapes', 'rapports.documents'])->findOrFail($projet->id_projet);
        $prive = $user && ($user->id_utilisateur === $p->id_porteur || $user->aRole('admin'));
        $p->setRelation('documents', $p->documents()->when(! $prive, fn ($q) => $q->where('type_document', '!=', 'justificatif_identite'))->get());

        $data = $this->presenter($p);
        if ($prive) {
            $data['moderations'] = $p->moderations()->orderByDesc('id_moderation')->get();
        }

        return $data;
    }

    // CREATE (brouillon)
    public function store(Request $request)
    {
        $projet = new Projet($request->validate($this->regles(true)));
        $projet->id_porteur = $request->user()->id_utilisateur;
        $projet->save();

        return response()->json($this->presenter($projet->refresh()), 201);
    }

    // UPDATE
    public function update(Request $request, Projet $projet, TraceService $trace)
    {
        Gate::authorize('gerer', $projet);
        abort_if($projet->statut_projet === 'soumis', 409, 'Projet en cours d\'examen : modification impossible.');

        $data = $request->validate($this->regles(false));

        if ($projet->statut_projet !== 'valide') {
            $projet->update($data);

            return $this->presenter($projet);
        }

        // Projet validé : seuls description et localisation changent, et chaque changement est historisé (RG14)
        $interdits = collect($data)->except(['description', 'localisation'])
            ->filter(fn ($v, $k) => (string) $v !== (string) ($k === 'date_limite' ? $projet->date_limite?->format('Y-m-d') : $projet->$k));
        abort_if($interdits->isNotEmpty(), 422, 'Champs verrouillés après validation : '.$interdits->keys()->implode(', '));

        $projet->fill(collect($data)->only(['description', 'localisation'])->all());
        if ($projet->isDirty()) {
            $date = now()->startOfSecond();
            while (HistoriqueModification::where('id_projet', $projet->id_projet)->where('date_modification', $date->format('Y-m-d H:i:s'))->exists()) {
                $date->addSecond();
            }
            DB::transaction(function () use ($projet, $request, $date) {
                foreach ($projet->getDirty() as $champ => $valeur) {
                    HistoriqueModification::create([
                        'champ_modifie' => $champ, 'ancienne_valeur' => $projet->getOriginal($champ), 'nouvelle_valeur' => $valeur,
                        'date_modification' => $date->format('Y-m-d H:i:s'),
                        'id_projet' => $projet->id_projet, 'id_utilisateur' => $request->user()->id_utilisateur,
                    ]);
                }
                $projet->save();
            });
            $trace->tracer('modification_importante', $projet->id_projet, date: $date);
        }

        return $this->presenter($projet);
    }

    // DELETE (brouillons seulement : le reste doit garder son historique)
    public function destroy(Projet $projet)
    {
        Gate::authorize('gerer', $projet);
        abort_unless($projet->statut_projet === 'brouillon', 409, 'Seul un brouillon peut être supprimé.');

        DB::transaction(function () use ($projet) {
            $projet->documents->each(function ($d) {
                Storage::delete($d->chemin_fichier);
                $d->delete();
            });
            $projet->evaluations()->delete();
            $projet->rapports()->delete();
            $projet->delete(); // les étapes sont supprimées en cascade
        });

        return response()->noContent();
    }

    // brouillon / rejeté -> soumis, puis analyses automatiques
    public function soumettre(Projet $projet, EvaluationService $evaluations)
    {
        Gate::authorize('gerer', $projet);
        abort_unless(in_array($projet->statut_projet, ['brouillon', 'rejete']), 409, 'Projet déjà soumis ou validé.');

        $manquants = collect(['description', 'localisation', 'budget_previsionnel', 'objectif_financier', 'date_limite'])
            ->filter(fn ($c) => blank($projet->$c))->values();
        if (! $projet->etapes()->exists()) {
            $manquants->push('au moins une étape');
        }
        abort_if($manquants->isNotEmpty(), 422, 'À compléter : '.$manquants->implode(', '));
        abort_if($projet->date_limite->isPast(), 422, 'La date limite doit être dans le futur.');

        $projet->forceFill(['statut_projet' => 'soumis'])->save();
        $evaluations->evaluer($projet, 'faisabilite');
        $evaluations->evaluer($projet, 'transparence');

        return $this->presenter($projet);
    }

    // Historique public des modifications (sans l'identité de l'auteur)
    public function historique(Projet $projet)
    {
        abort_unless($projet->estVisiblePar(auth('sanctum')->user()), 404);

        return $projet->historiques()->orderByDesc('id_historique')->get()->makeHidden('id_utilisateur');
    }

    private function regles(bool $creation): array
    {
        $requis = $creation ? 'required' : 'sometimes|required';

        return [
            'titre' => "$requis|string|max:150",
            'id_categorie' => "$requis|integer|exists:categorie,id_categorie",
            'description' => 'nullable|string|max:20000',
            'localisation' => 'nullable|string|max:100',
            'budget_previsionnel' => 'nullable|numeric|min:1|max:9999999999',
            'objectif_financier' => 'nullable|numeric|min:500|max:9999999999',
            'date_limite' => 'nullable|date_format:Y-m-d|after:today',
        ];
    }

    private function requeteAvecTotaux()
    {
        // Le porteur : seulement des informations publiques (pas d'e-mail ni de téléphone)
        return Projet::with(['categorie', 'porteur:id_utilisateur,nom,prenom,organisation,ville', 'campagne' => function ($q) {
            $q->withSum(['contributions as montant_collecte' => fn ($c) => $c->where('statut_contribution', 'confirmee')], 'montant')
                ->withCount(['contributions as nb_contributeurs' => fn ($c) => $c->where('statut_contribution', 'confirmee')->select(DB::raw('count(distinct id_contributeur)'))]);
        }, 'documents' => fn ($q) => $q->where('type_document', 'photo')]);
    }

    private function presenter(Projet $p): array
    {
        $data = $p->toArray();
        $collecte = (float) ($p->campagne?->montant_collecte ?? 0);
        $data['montant_collecte'] = $collecte;
        $data['nb_contributeurs'] = (int) ($p->campagne?->nb_contributeurs ?? 0);
        $data['progression'] = $p->objectif_financier ? round($collecte / $p->objectif_financier * 100, 2) : 0;
        $data['jours_restants'] = $p->date_limite && $p->campagne?->statut_campagne === 'active'
            ? max(0, (int) today()->diffInDays($p->date_limite, false)) : 0;

        return $data;
    }
}
