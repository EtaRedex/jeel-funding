<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// CRUD simple : le meilleur fichier pour comprendre le principe
class CategorieController extends Controller
{
    public function index()
    {
        return Categorie::orderBy('nom_categorie')->get();
    }

    public function show(Categorie $categorie)
    {
        return $categorie;
    }

    public function store(Request $request)
    {
        return response()->json(Categorie::create($this->valider($request)), 201);
    }

    public function update(Request $request, Categorie $categorie)
    {
        $categorie->update($this->valider($request, $categorie));

        return $categorie;
    }

    public function destroy(Categorie $categorie)
    {
        abort_if($categorie->projets()->exists(), 409, 'Catégorie utilisée par des projets.');
        $categorie->delete();

        return response()->noContent();
    }

    private function valider(Request $request, ?Categorie $categorie = null): array
    {
        return $request->validate([
            'nom_categorie' => ['required', 'string', 'max:50', Rule::unique('categorie', 'nom_categorie')->ignore($categorie?->id_categorie, 'id_categorie')],
            'description_categorie' => 'nullable|string|max:255',
        ]);
    }
}
