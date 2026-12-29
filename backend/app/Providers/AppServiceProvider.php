<?php

namespace App\Providers;

use App\Models\Projet;
use App\Models\Utilisateur;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Seul le porteur gère son projet
        Gate::define('gerer', fn (Utilisateur $u, Projet $p) => $u->id_utilisateur === $p->id_porteur);

        RateLimiter::for('auth', fn (Request $r) => Limit::perMinute(10)->by($r->ip()));
        RateLimiter::for('ia', fn (Request $r) => Limit::perMinute(15)->by($r->user()?->id_utilisateur ?: $r->ip()));
    }
}
