<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

// ÉTAPE 1 : inscription, authentification, profil et rôles (CRUD utilisateur)
class AuthController extends Controller
{
    private function reglesProfil(): array
    {
        return [
            'telephone' => 'nullable|string|max:20',
            'ville' => 'nullable|string|max:50',
            'type_profil' => ['nullable', Rule::in(['etudiant', 'association', 'entrepreneur', 'particulier'])],
            'organisation' => 'nullable|string|max:100',
            'biographie' => 'nullable|string|max:2000',
        ];
    }

    // CREATE
    public function register(Request $request)
    {
        $data = $request->validate($this->reglesProfil() + [
            'nom' => 'required|string|max:50',
            'prenom' => 'required|string|max:50',
            'email' => 'required|email|max:100|unique:utilisateur,email',
            'mot_de_passe' => 'required|string|min:8',
            'roles' => 'required|array|min:1',
            'roles.*' => 'in:porteur,contributeur', // admin ne s'inscrit jamais lui-même
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = Utilisateur::create($data);
            $user->roles()->attach(Role::whereIn('libelle_role', $data['roles'])->pluck('id_role'));

            return $user;
        });

        return response()->json($this->reponse($user), 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'mot_de_passe' => 'required|string']);
        $user = Utilisateur::where('email', $data['email'])->first();

        abort_unless($user && Hash::check($data['mot_de_passe'], $user->mot_de_passe), 401, 'E-mail ou mot de passe incorrect.');
        abort_if($user->statut_compte !== 'actif', 403, 'Compte suspendu.');

        return $this->reponse($user);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->noContent();
    }

    // READ
    public function me(Request $request)
    {
        return $request->user()->load('roles');
    }

    // UPDATE
    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate($this->reglesProfil() + [
            'nom' => 'sometimes|required|string|max:50',
            'prenom' => 'sometimes|required|string|max:50',
            'email' => ['sometimes', 'required', 'email', 'max:100', Rule::unique('utilisateur', 'email')->ignore($user->id_utilisateur, 'id_utilisateur')],
            'mot_de_passe' => 'sometimes|required|string|min:8',
            'ajouter_role' => 'sometimes|in:porteur,contributeur',
        ]);
        $user->update($data);
        if (isset($data['ajouter_role'])) {
            $user->roles()->syncWithoutDetaching([Role::where('libelle_role', $data['ajouter_role'])->value('id_role')]);
        }

        return $user->load('roles');
    }

    // DELETE : on anonymise (loi 09-08) pour garder l'historique des contributions
    public function destroy(Request $request)
    {
        $user = $request->user();
        $user->forceFill([
            'nom' => 'Compte', 'prenom' => 'Supprimé', 'email' => 'supprime-'.$user->id_utilisateur.'@invalid.local',
            'mot_de_passe' => Str::random(40), 'telephone' => null, 'ville' => null, 'organisation' => null,
            'biographie' => null, 'statut_compte' => 'suspendu',
        ])->save();
        $user->tokens()->delete();

        return response()->noContent();
    }

    private function reponse(Utilisateur $user): array
    {
        return ['utilisateur' => $user->load('roles'), 'token' => $user->createToken('web', ['*'], now()->addDays(7))->plainTextToken];
    }
}
