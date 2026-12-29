<?php

namespace App\Services;

use App\Models\Campagne;
use App\Models\Contribution;
use App\Models\Etape;
use App\Models\EvenementCritique;
use App\Models\HistoriqueModification;
use App\Models\Projet;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * RG13 : on ne garde que l'empreinte SHA-256 et la référence blockchain.
 * Aucune donnée personnelle n'entre dans le calcul envoyé sur la chaîne.
 */
class TraceService
{
    // 4 premiers octets de keccak256 des fonctions du contrat JeelTrace
    private const SEL_ENREGISTRER = '0xc37fe8ba';

    private const SEL_DATES = '0xa68276da';

    public function tracer(string $type, int $idProjet, ?int $idContribution = null, ?int $numEtape = null, $date = null): EvenementCritique
    {
        $e = new EvenementCritique([
            'type_evenement' => $type,
            'date_evenement' => ($date ?? now())->format('Y-m-d H:i:s'),
            'id_projet' => $idProjet,
            'id_contribution' => $idContribution,
            'num_etape' => $numEtape,
            'statut_enregistrement' => 'en_attente',
        ]);
        $e->empreinte_sha256 = $this->empreinte($e);
        $e->save();
        $this->enregistrer($e);

        return $e;
    }

    /** Recalcule l'empreinte à partir des données actuelles de la base. */
    public function empreinte(EvenementCritique $e): string
    {
        $p = Projet::findOrFail($e->id_projet);
        $montant = fn ($v) => number_format((float) $v, 2, '.', '');

        $donnees = match ($e->type_evenement) {
            // Champs figés après validation
            'validation_projet' => [
                'titre' => $p->titre, 'budget' => $montant($p->budget_previsionnel),
                'objectif' => $montant($p->objectif_financier), 'date_limite' => $p->date_limite?->format('Y-m-d'),
            ],
            'contribution_confirmee' => (function () use ($e, $montant) {
                $c = Contribution::findOrFail($e->id_contribution);

                return ['id' => $c->id_contribution, 'montant' => $montant($c->montant), 'reference' => $c->reference_transaction,
                    'campagne' => $c->id_campagne, 'recu' => $c->numero_recu, 'statut' => $c->statut_contribution];
            })(),
            'modification_importante' => HistoriqueModification::where('id_projet', $p->id_projet)
                ->where('date_modification', $e->date_evenement)->orderBy('id_historique')
                ->get(['champ_modifie', 'ancienne_valeur', 'nouvelle_valeur'])->toArray(),
            'validation_etape' => (function () use ($e, $montant) {
                $etape = Etape::where('id_projet', $e->id_projet)->where('num_etape', $e->num_etape)->firstOrFail();

                return ['num' => $etape->num_etape, 'titre' => $etape->titre_etape, 'budget' => $montant($etape->budget_etape),
                    'rapports' => $etape->rapports()->orderBy('id_rapport')->get(['titre_rapport', 'contenu_rapport'])->toArray()];
            })(),
            'cloture_campagne' => (function () use ($p, $montant) {
                $c = Campagne::where('id_projet', $p->id_projet)->firstOrFail();

                return ['campagne' => $c->id_campagne, 'statut' => $c->statut_campagne, 'montant' => $montant($c->montantCollecte())];
            })(),
        };

        return hash('sha256', json_encode([
            'type' => $e->type_evenement, 'projet' => (int) $e->id_projet, 'donnees' => $donnees,
        ], JSON_UNESCAPED_UNICODE));
    }

    /** Envoie l'empreinte au smart contract (nœud local Hardhat). Une panne ne bloque jamais l'application. */
    public function enregistrer(EvenementCritique $e): void
    {
        if (! config('jeel.blockchain_contract')) {
            return; // blockchain non configurée : l'événement reste "en_attente"
        }
        try {
            $from = $this->rpc('eth_accounts')[0];
            $tx = $this->rpc('eth_sendTransaction', [[
                'from' => $from, 'to' => config('jeel.blockchain_contract'),
                'data' => self::SEL_ENREGISTRER.$e->empreinte_sha256,
            ]]);
            $recu = null;
            for ($i = 0; $i < 10 && ! $recu; $i++) {
                $recu = $this->rpc('eth_getTransactionReceipt', [$tx]);
                $recu ?: usleep(300000);
            }
            $ok = $recu && $recu['status'] === '0x1';
            $e->update([
                'hash_transaction' => $tx,
                'numero_bloc' => $recu ? hexdec($recu['blockNumber']) : null,
                'statut_enregistrement' => $ok ? 'enregistre' : 'echec',
            ]);
        } catch (\Throwable $ex) {
            Log::warning('Blockchain : '.$ex->getMessage());
            $e->update(['statut_enregistrement' => 'echec']);
        }
    }

    /** null = blockchain indisponible ; true/false = empreinte présente ou non sur la chaîne. */
    public function presentSurChaine(string $empreinte): ?bool
    {
        if (! config('jeel.blockchain_contract')) {
            return null;
        }
        try {
            $r = $this->rpc('eth_call', [['to' => config('jeel.blockchain_contract'), 'data' => self::SEL_DATES.$empreinte], 'latest']);

            return trim(substr($r, 2), '0') !== '';
        } catch (\Throwable) {
            return null;
        }
    }

    private function rpc(string $method, array $params = []): mixed
    {
        $r = Http::timeout(5)->post(config('jeel.blockchain_rpc'), ['jsonrpc' => '2.0', 'id' => 1, 'method' => $method, 'params' => $params])->throw()->json();
        if (isset($r['error'])) {
            throw new \RuntimeException($r['error']['message']);
        }

        return $r['result'];
    }
}
