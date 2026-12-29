<?php

namespace App\Services;

use App\Models\Campagne;
use Illuminate\Support\Facades\DB;

class CampagneService
{
    public function __construct(private TraceService $trace) {}

    /** active -> reussie (objectif atteint) ou echouee. Sans effet si déjà clôturée. */
    public function cloturer(Campagne $campagne): Campagne
    {
        $fermee = DB::transaction(function () use ($campagne) {
            $c = Campagne::lockForUpdate()->findOrFail($campagne->id_campagne);
            if ($c->statut_campagne !== 'active') {
                return false;
            }
            $atteint = $c->montantCollecte() >= $c->projet->objectif_financier;
            $c->update(['statut_campagne' => $atteint ? 'reussie' : 'echouee', 'date_cloture' => now()]);

            return true;
        });

        if ($fermee) {
            $this->trace->tracer('cloture_campagne', $campagne->id_projet);
        }

        return $campagne->refresh();
    }
}
