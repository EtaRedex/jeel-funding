<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Utilisateur;
use Illuminate\Http\Request;

// ÉTAPE 4 : gestion des utilisateurs par l'administrateur
class UtilisateurController extends Controller
{
    public function index()
    {
        return Utilisateur::with('roles')->orderBy('id_utilisateur')->paginate(20);
    }

    public function show(Utilisateur $utilisateur)
    {
        return $utilisateur->load('roles');
    }

    public function update(Request $request, Utilisateur $utilisateur)
    {
        $data = $request->validate([
            'statut_compte' => 'sometimes|in:actif,suspendu',
            'roles' => 'sometimes|array|min:1',
            'roles.*' => 'in:porteur,contributeur,admin',
        ]);
        abort_if($utilisateur->id_utilisateur === $request->user()->id_utilisateur, 422, 'Impossible de modifier votre propre compte ici.');

        if (isset($data['statut_compte'])) {
            $utilisateur->forceFill(['statut_compte' => $data['statut_compte']])->save();
            if ($data['statut_compte'] === 'suspendu') {
                $utilisateur->tokens()->delete(); // déconnexion immédiate
            }
        }
        if (isset($data['roles'])) {
            $utilisateur->roles()->sync(Role::whereIn('libelle_role', $data['roles'])->pluck('id_role'));
        }

        return $utilisateur->load('roles');
    }
}
