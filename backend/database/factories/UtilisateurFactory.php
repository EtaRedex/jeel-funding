<?php

namespace Database\Factories;

use App\Models\Role;
use App\Models\Utilisateur;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Utilisateur>
 */
class UtilisateurFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nom' => fake()->lastName(),
            'prenom' => fake()->firstName(),
            'email' => fake()->unique()->safeEmail(),
            'mot_de_passe' => 'password123', // haché par le cast du modèle
        ];
    }

    public function porteur(): static
    {
        return $this->avecRole('porteur');
    }

    public function contributeur(): static
    {
        return $this->avecRole('contributeur');
    }

    private function avecRole(string $libelle): static
    {
        return $this->afterCreating(fn (Utilisateur $u) => $u->roles()->attach(
            Role::firstOrCreate(['libelle_role' => $libelle])->id_role
        ));
    }
}
