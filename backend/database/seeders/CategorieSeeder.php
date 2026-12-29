<?php

namespace Database\Seeders;

use App\Models\Categorie;
use Illuminate\Database\Seeder;

class CategorieSeeder extends Seeder
{
    public function run(): void
    {
        // Mêmes noms que les "sectors" du frontend
        $categories = ['Education', 'Scholarships', 'Healthcare', 'Agriculture', 'Renewable Energy', 'Small Business', 'Technology', 'Environment', 'Community', 'Arts & Culture', 'Water & Sanitation', "Women's Economic Empowerment", 'Youth Entrepreneurship', 'Housing & Social Development', 'Science & Research'];
        foreach ($categories as $nom) {
            Categorie::firstOrCreate(['nom_categorie' => $nom]);
        }
    }
}
