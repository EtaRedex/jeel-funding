<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Projet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

// ÉTAPE 7 : justificatifs et photos, avec empreinte SHA-256
class DocumentController extends Controller
{
    public function index(Projet $projet)
    {
        $user = auth('sanctum')->user();
        abort_unless($projet->estVisiblePar($user), 404);
        $prive = $user && ($user->id_utilisateur === $projet->id_porteur || $user->aRole('admin'));

        return $projet->documents()->when(! $prive, fn ($q) => $q->where('type_document', '!=', 'justificatif_identite'))->get();
    }

    public function store(Request $request, Projet $projet)
    {
        Gate::authorize('gerer', $projet);
        $data = $request->validate([
            'fichier' => 'required|file|max:5120|mimes:pdf,jpg,jpeg,png,webp',
            'type_document' => 'required|in:justificatif_budget,justificatif_identite,photo,autre',
            'id_rapport' => 'nullable|integer',
        ]);
        if (! empty($data['id_rapport'])) {
            abort_unless($projet->rapports()->where('id_rapport', $data['id_rapport'])->exists(), 422, 'Rapport d\'un autre projet.');
        }
        $fichier = $request->file('fichier');

        $doc = Document::create([
            'nom_fichier' => mb_substr($fichier->getClientOriginalName(), 0, 150),
            'type_document' => $data['type_document'],
            'chemin_fichier' => $fichier->store('documents/'.$projet->id_projet), // disque privé
            'empreinte_sha256' => hash_file('sha256', $fichier->getRealPath()),
            'id_projet' => $projet->id_projet,
            'id_rapport' => $data['id_rapport'] ?? null,
        ]);

        return response()->json($doc, 201);
    }

    public function download(Document $document)
    {
        $this->lisible($document);

        return Storage::download($document->chemin_fichier, $document->nom_fichier);
    }

    public function verifier(Document $document)
    {
        $this->lisible($document);
        $intact = Storage::exists($document->chemin_fichier)
            && hash_file('sha256', Storage::path($document->chemin_fichier)) === $document->empreinte_sha256;

        return ['intact' => $intact, 'empreinte_sha256' => $document->empreinte_sha256];
    }

    public function update(Request $request, Document $document)
    {
        Gate::authorize('gerer', $document->projet);
        $document->update($request->validate(['type_document' => 'required|in:justificatif_budget,justificatif_identite,photo,autre']));

        return $document->makeHidden('projet');
    }

    public function destroy(Document $document)
    {
        Gate::authorize('gerer', $document->projet);
        abort_unless($document->projet->statut_projet === 'brouillon', 409, 'Les pièces d\'un projet soumis sont conservées.');
        Storage::delete($document->chemin_fichier);
        $document->delete();

        return response()->noContent();
    }

    private function lisible(Document $document): void
    {
        $user = auth('sanctum')->user();
        $projet = $document->projet;
        abort_unless($projet->estVisiblePar($user), 404);
        if ($document->type_document === 'justificatif_identite') {
            abort_unless($user && ($user->id_utilisateur === $projet->id_porteur || $user->aRole('admin')), 404);
        }
        $document->unsetRelation('projet');
        $document->setRelation('projet', $projet->withoutRelations());
    }
}
