<?php

namespace Database\Seeders;

use App\Models\Critere;
use Illuminate\Database\Seeder;

class CritereSeeder extends Seeder
{
    public function run(): void
    {
        $criteres = [
            'faisabilite' => ['Adéquation du budget' => 20, 'Réalisme du calendrier' => 20, 'Clarté des objectifs' => 20, 'Disponibilité des ressources' => 20, 'Complétude du plan de réalisation' => 20],
            'transparence' => ['Qualité de la description' => 20, 'Documentation budgétaire' => 20, 'Identification du porteur' => 15, 'Étapes prévues' => 15, 'Mises à jour publiées' => 15, 'Pièces justificatives' => 15],
        ];
        foreach ($criteres as $type => $liste) {
            foreach ($liste as $libelle => $max) {
                Critere::firstOrCreate(['libelle_critere' => $libelle, 'type_evaluation' => $type], ['points_max' => $max]);
            }
        }
    }
}
