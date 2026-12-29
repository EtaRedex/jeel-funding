<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Utilisateur;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Compte administrateur (changez le mot de passe dans .env AVANT de lancer le seeder)
        $password = env('ADMIN_PASSWORD');
        if ($password && ! Utilisateur::where('email', 'admin@jeel.test')->exists()) {
            $admin = Utilisateur::create(['nom' => 'Admin', 'prenom' => 'Jeel', 'email' => 'admin@jeel.test', 'mot_de_passe' => $password]);
            $admin->roles()->attach(Role::where('libelle_role', 'admin')->value('id_role'));
        }
    }
}
