<?php

use App\Models\Campagne;
use App\Models\EvenementCritique;
use App\Services\CampagneService;
use App\Services\TraceService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('campagnes:cloturer', function (CampagneService $service) {
    $n = 0;
    Campagne::where('statut_campagne', 'active')
        ->whereHas('projet', fn ($q) => $q->whereDate('date_limite', '<', today()))
        ->get()
        ->each(function ($c) use ($service, &$n) {
            $service->cloturer($c);
            $n++;
        });
    $this->info("$n campagne(s) clôturée(s).");
})->purpose('Clôture les campagnes arrivées à échéance');

Artisan::command('evenements:renvoyer', function (TraceService $trace) {
    EvenementCritique::whereIn('statut_enregistrement', ['en_attente', 'echec'])->get()->each(fn ($e) => $trace->enregistrer($e));
    $this->info('Terminé.');
})->purpose('Renvoie sur la blockchain les événements non enregistrés');

Schedule::command('campagnes:cloturer')->hourly();
