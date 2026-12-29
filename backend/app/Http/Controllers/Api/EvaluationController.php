<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Evaluation;
use App\Models\Projet;
use App\Services\EvaluationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

// ÉTAPE 6 : Feasibility Lab et indice de transparence (créer + lire ; l'historique est conservé)
class EvaluationController extends Controller
{
    public function __construct(private EvaluationService $service) {}

    public function index(Projet $projet)
    {
        $user = auth('sanctum')->user();
        abort_unless($projet->estVisiblePar($user), 404);
        $prive = $user && ($user->id_utilisateur === $projet->id_porteur || $user->aRole('admin'));

        // Le public voit l'indice de transparence ; la faisabilité reste au porteur et à l'admin
        return $projet->evaluations()->when(! $prive, fn ($q) => $q->where('type_evaluation', 'transparence'))
            ->orderByDesc('id_evaluation')->get()->map(fn (Evaluation $e) => $this->service->presenter($e));
    }

    public function store(Request $request, Projet $projet)
    {
        Gate::authorize('gerer', $projet);
        $data = $request->validate(['type_evaluation' => 'required|in:faisabilite,transparence']);

        return response()->json($this->service->evaluer($projet, $data['type_evaluation']), 201);
    }
}
