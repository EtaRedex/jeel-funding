<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Campagne;
use App\Models\Contribution;
use App\Models\Projet;
use App\Services\CampagneService;
use App\Services\TraceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

// ÉTAPE 5 : contributions SIMULÉES (aucun argent réel)
class ContributionController extends Controller
{
    public function index(Request $request)
    {
        return $request->user()->contributions()->with('campagne.projet:id_projet,titre')->orderByDesc('id_contribution')->get();
    }

    public function show(Request $request, Contribution $contribution)
    {
        $this->mienne($request, $contribution);

        return $contribution->load('campagne.projet:id_projet,titre');
    }

    // CREATE : simulee
    public function store(Request $request, Projet $projet, CampagneService $campagnes)
    {
        $data = $request->validate([
            'montant' => 'required|numeric|min:20|max:9999999999|decimal:0,2',
            'reference_transaction' => 'nullable|string|max:50',
        ]);
        $user = $request->user();

        // RG7 : un porteur ne contribue pas à son propre projet
        abort_if($projet->id_porteur === $user->id_utilisateur, 422, 'Vous ne pouvez pas contribuer à votre propre projet.');

        // Anti-doublon : la même référence renvoie la contribution déjà créée
        $reference = $data['reference_transaction'] ?? (string) Str::uuid();
        if ($existante = Contribution::where('reference_transaction', $reference)->first()) {
            abort_unless($existante->id_contributeur == $user->id_utilisateur
                && $existante->campagne->id_projet == $projet->id_projet
                && $existante->montant == $data['montant'], 409, 'Référence déjà utilisée.');

            return $existante->unsetRelation('campagne');
        }

        $campagne = $this->campagneOuverte($projet->campagne, $campagnes);

        $contribution = Contribution::create([
            'montant' => $data['montant'], 'reference_transaction' => $reference,
            'id_contributeur' => $user->id_utilisateur, 'id_campagne' => $campagne->id_campagne,
        ]);

        return response()->json($contribution->refresh(), 201);
    }

    // UPDATE : simulee -> confirmee
    public function confirmer(Request $request, Contribution $contribution, CampagneService $campagnes, TraceService $trace)
    {
        $this->mienne($request, $contribution);
        $this->campagneOuverte($contribution->campagne, $campagnes);

        DB::transaction(function () use ($contribution) {
            // Verrou : deux confirmations simultanées ne peuvent pas dépasser l'objectif
            $campagne = Campagne::lockForUpdate()->find($contribution->id_campagne);
            $c = Contribution::lockForUpdate()->find($contribution->id_contribution);
            abort_unless($c->statut_contribution === 'simulee', 409, 'Contribution déjà traitée.');
            abort_unless($campagne->statut_campagne === 'active', 409, 'Campagne clôturée.');

            $reste = round($campagne->projet->objectif_financier - $campagne->montantCollecte(), 2);
            abort_if($c->montant > $reste, 422, "Il ne reste que $reste MAD à collecter.");

            $c->update(['statut_contribution' => 'confirmee', 'numero_recu' => sprintf('REC-%s-%06d', now()->year, $c->id_contribution)]);
        });

        $trace->tracer('contribution_confirmee', $contribution->campagne->id_projet, $contribution->id_contribution);

        $campagne = $contribution->campagne->fresh();
        if ($campagne->montantCollecte() >= $campagne->projet->objectif_financier) {
            $campagnes->cloturer($campagne);
        }

        return $contribution->fresh();
    }

    // "DELETE" logique : simulee -> annulee (on ne supprime jamais une trace financière)
    public function destroy(Request $request, Contribution $contribution)
    {
        $this->mienne($request, $contribution);
        abort_unless($contribution->statut_contribution === 'simulee', 409, 'Seule une contribution non confirmée peut être annulée.');
        $contribution->update(['statut_contribution' => 'annulee']);

        return $contribution;
    }

    public function recu(Request $request, Contribution $contribution)
    {
        $this->mienne($request, $contribution);
        abort_unless($contribution->numero_recu, 404, 'Pas de reçu : contribution non confirmée.');

        return [
            'numero_recu' => $contribution->numero_recu,
            'contributeur' => $request->user()->prenom.' '.$request->user()->nom,
            'projet' => $contribution->campagne->projet->titre,
            'montant_mad' => $contribution->montant,
            'date' => $contribution->date_contribution,
            'reference' => $contribution->reference_transaction,
            'mention' => 'Reçu de démonstration : aucun paiement réel.',
        ];
    }

    private function mienne(Request $request, Contribution $c): void
    {
        abort_unless($c->id_contributeur == $request->user()->id_utilisateur, 404);
    }

    private function campagneOuverte(?Campagne $campagne, CampagneService $campagnes): Campagne
    {
        abort_unless($campagne && $campagne->statut_campagne === 'active', 409, 'Aucune campagne active.');
        if ($campagne->projet->date_limite->endOfDay()->isPast()) {
            $campagnes->cloturer($campagne);
            abort(409, 'Campagne arrivée à échéance.');
        }

        return $campagne;
    }
}
