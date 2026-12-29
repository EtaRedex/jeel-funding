<?php

namespace Database\Factories;

use App\Models\Campagne;
use App\Models\Categorie;
use App\Models\Projet;
use App\Models\Utilisateur;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Projet>
 */
class ProjetFactory extends Factory
{
    public function definition(): array
    {
        $montant = fake()->numberBetween(1000, 50000);

        return [
            'titre' => fake()->sentence(4),
            'description' => fake()->paragraphs(3, true),
            'localisation' => fake()->city(),
            'budget_previsionnel' => $montant,
            'objectif_financier' => $montant,
            'date_limite' => today()->addDays(fake()->numberBetween(15, 90)),
            'id_porteur' => Utilisateur::factory()->porteur(),
            // Réutilise une catégorie existante, sinon en crée une
            'id_categorie' => fn () => Categorie::inRandomOrder()->value('id_categorie') ?? Categorie::factory()->create()->id_categorie,
        ];
    }

    // Projet validé avec sa campagne active (RG5)
    public function valide(): static
    {
        return $this->state(['statut_projet' => 'valide'])
            ->afterCreating(fn (Projet $p) => Campagne::create(['id_projet' => $p->id_projet, 'statut_campagne' => 'active']));
    }
}
