<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Campagne;
use App\Models\Contribution;
use App\Models\Moderation;
use App\Models\Projet;
use App\Models\Utilisateur;
use App\Services\TraceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// ÉTAPE 4 : modération, publication des campagnes, statistiques
class AdminController extends Controller
{
    public function projets(Request $request)
    {
        $statut = $request->validate(['statut' => 'nullable|in:brouillon,soumis,valide,rejete'])['statut'] ?? 'soumis';

        return Projet::with(['porteur', 'categorie'])->where('statut_projet', $statut)->orderBy('id_projet')->paginate(20);
    }

    public function moderer(Request $request, Projet $projet, TraceService $trace)
    {
        $data = $request->validate([
            'decision' => 'required|in:valide,rejete',
            'commentaire_moderation' => 'required_if:decision,rejete|nullable|string|max:2000',
        ]);
        abort_if($projet->id_porteur === $request->user()->id_utilisateur, 403, 'Vous ne pouvez pas modérer votre projet.');

        DB::transaction(function () use ($request, $projet, $data) {
            $p = Projet::lockForUpdate()->find($projet->id_projet);
            abort_unless($p->statut_projet === 'soumis', 409, 'Ce projet n\'est pas en attente d\'examen.');
            abort_if($data['decision'] === 'valide' && $p->date_limite->isPast(), 422, 'Date limite dépassée : rejetez le projet.');

            Moderation::create($data + ['id_projet' => $p->id_projet, 'id_admin' => $request->user()->id_utilisateur]);
            $p->forceFill(['statut_projet' => $data['decision']])->save();

            // RG5 : projet validé => sa campagne (unique) est publiée
            if ($data['decision'] === 'valide') {
                Campagne::create(['id_projet' => $p->id_projet, 'statut_campagne' => 'active']);
            }
        });

        if ($data['decision'] === 'valide') {
            $trace->tracer('validation_projet', $projet->id_projet);
        }

        return $projet->fresh()->load(['campagne', 'moderations']);
    }

    public function statistiques()
    {
        return [
            'utilisateurs' => Utilisateur::count(),
            'projets_par_statut' => Projet::selectRaw('statut_projet, count(*) as total')->groupBy('statut_projet')->pluck('total', 'statut_projet'),
            'campagnes_par_statut' => Campagne::selectRaw('statut_campagne, count(*) as total')->groupBy('statut_campagne')->pluck('total', 'statut_campagne'),
            'total_collecte_mad' => (float) Contribution::where('statut_contribution', 'confirmee')->sum('montant'),
        ];
    }
}
