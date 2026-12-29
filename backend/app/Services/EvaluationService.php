<?php

namespace App\Services;

use App\Models\Critere;
use App\Models\Evaluation;
use App\Models\Projet;
use App\Models\ResultatCritere;
use Illuminate\Support\Facades\DB;

/**
 * Feasibility Lab + Project Transparency Index.
 * Règles simples et explicables : chaque critère donne des points, une explication et un conseil.
 */
class EvaluationService
{
    public function evaluer(Projet $projet, string $type): Evaluation
    {
        $projet->load(['etapes', 'documents', 'rapports', 'porteur']);
        $calculs = $type === 'faisabilite' ? $this->faisabilite($projet) : $this->transparence($projet);

        return DB::transaction(function () use ($projet, $type, $calculs) {
            $criteres = Critere::where('type_evaluation', $type)->get()->keyBy('libelle_critere');
            $conseils = [];
            $lignes = [];
            foreach ($calculs as $libelle => [$points, $explication, $conseil]) {
                $c = $criteres[$libelle];
                $points = max(0, min($c->points_max, (int) round($points)));
                if ($points < $c->points_max * 0.6) {
                    $conseils[] = $conseil;
                }
                $lignes[] = ['id_critere' => $c->id_critere, 'points_obtenus' => $points, 'explication' => $explication,
                    'recommandation' => $points < $c->points_max ? $conseil : null];
            }
            $evaluation = Evaluation::create([
                'type_evaluation' => $type, 'id_projet' => $projet->id_projet,
                'synthese' => $conseils ? 'Points à améliorer : '.implode(' ', $conseils) : 'Aucun avertissement majeur.',
            ]);
            foreach ($lignes as $l) {
                ResultatCritere::create($l + ['id_evaluation' => $evaluation->id_evaluation]);
            }

            return $this->presenter($evaluation);
        });
    }

    /** score_global est calculé (somme des points), jamais stocké. */
    public function presenter(Evaluation $e): Evaluation
    {
        $e->load('resultats.critere');
        $e->setAttribute('score_global', $e->resultats->sum('points_obtenus'));

        return $e;
    }

    private function faisabilite(Projet $p): array
    {
        $etapes = $p->etapes;
        $n = max(1, $etapes->count());
        $total = $etapes->sum('budget_etape');
        $budget = (float) $p->budget_previsionnel;
        $ecart = $budget > 0 ? abs($total - $budget) / $budget : 1;
        $jours = $p->date_limite ? (int) today()->diffInDays($p->date_limite, false) : 0;
        $dates = $etapes->pluck('date_prevue')->filter()->values();
        $ordonnees = $dates->count() === $etapes->count() && $etapes->count() > 0
            && $dates->map->timestamp->all() === $dates->map->timestamp->sort()->values()->all();
        $desc = (string) $p->description;
        $mots = preg_match('/objectif|but|bénéficiaire|élève|étudiant|famille|goal|student|famil|resident/iu', $desc);

        return [
            'Adéquation du budget' => [
                ($budget > 0 && $p->objectif_financier <= $budget ? 8 : 0) + ($ecart <= 0.1 ? 12 : ($ecart <= 0.3 ? 6 : 0)),
                "Étapes : $total MAD pour un budget prévisionnel de $budget MAD.",
                'Alignez la somme des budgets des étapes sur le budget prévisionnel.'],
            'Réalisme du calendrier' => [
                ($jours >= 15 && $jours <= 120 ? 10 : 0) + ($dates->count() === $etapes->count() && $etapes->count() ? 5 : 0) + ($ordonnees ? 5 : 0),
                "Collecte sur $jours jour(s), {$dates->count()} étape(s) datée(s).",
                'Prévoyez une collecte de 15 à 120 jours et datez les étapes dans l\'ordre.'],
            'Clarté des objectifs' => [
                (count(preg_split('/\s+/u', trim($p->titre))) >= 3 ? 5 : 0) + (mb_strlen($desc) >= 100 ? 5 : 0) + (mb_strlen($desc) >= 300 ? 5 : 0) + ($mots ? 5 : 0),
                'Description de '.mb_strlen($desc).' caractères.',
                'Décrivez les objectifs et les bénéficiaires (au moins 300 caractères).'],
            'Disponibilité des ressources' => [
                10 * $etapes->whereNotNull('budget_etape')->count() / $n + 10 * $etapes->filter(fn ($e) => filled($e->description_etape))->count() / $n,
                'Budget et description vérifiés pour chaque étape.',
                'Indiquez le budget et les ressources de chaque étape.'],
            'Complétude du plan de réalisation' => [
                min(3, $etapes->count()) * 4 + (filled($p->localisation) ? 4 : 0) + ($p->documents->where('type_document', 'justificatif_budget')->count() ? 4 : 0),
                "{$etapes->count()} étape(s) définie(s).",
                'Définissez au moins 3 étapes, la localisation et un justificatif budgétaire.'],
        ];
    }

    private function transparence(Projet $p): array
    {
        $docs = $p->documents;
        $u = $p->porteur;
        $len = mb_strlen((string) $p->description);

        return [
            'Qualité de la description' => [min(20, $len / 25), "$len caractères (20 points à partir de 500).", 'Détaillez la description du projet.'],
            'Documentation budgétaire' => [
                ($p->budget_previsionnel ? 5 : 0) + ($p->etapes->whereNotNull('budget_etape')->count() ? 5 : 0) + ($docs->where('type_document', 'justificatif_budget')->count() ? 10 : 0),
                'Budget, ventilation par étape et justificatif.', 'Ajoutez un devis ou justificatif budgétaire.'],
            'Identification du porteur' => [
                ($docs->where('type_document', 'justificatif_identite')->count() ? 8 : 0) + (filled($u->biographie) ? 4 : 0) + (filled($u->telephone) ? 3 : 0),
                'Justificatif d\'identité, biographie et téléphone.', 'Complétez votre profil et joignez un justificatif d\'identité.'],
            'Étapes prévues' => [5 * $p->etapes->count(), "{$p->etapes->count()} étape(s).", 'Découpez le projet en au moins 3 étapes.'],
            'Mises à jour publiées' => [5 * $p->rapports->count(), "{$p->rapports->count()} rapport(s).", 'Publiez des rapports d\'avancement.'],
            'Pièces justificatives' => [5 * $docs->count(), "{$docs->count()} document(s).", 'Ajoutez des photos et des justificatifs.'],
        ];
    }
}
