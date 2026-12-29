<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

// Utilisation : ->middleware('role:admin')
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        abort_unless($request->user()?->aRole(...$roles), 403, 'Action non autorisée pour votre rôle.');

        return $next($request);
    }
}
