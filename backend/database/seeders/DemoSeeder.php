<?php

namespace Database\Seeders;

use App\Models\Projet;
use App\Models\Utilisateur;
use Illuminate\Database\Seeder;

// Données de test : php artisan db:seed --class=DemoSeeder
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // Jamais de faux comptes en production
        if (! app()->environment('local', 'testing')) {
            return;
        }

        Utilisateur::factory(5)->contributeur()->create();
        Projet::factory(8)->valide()->create();
    }
}
