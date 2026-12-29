<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // L'ordre compte : AdminSeeder a besoin des rôles
        $this->call([
            RoleSeeder::class,
            CategorieSeeder::class,
            CritereSeeder::class,
            AdminSeeder::class,
        ]);
    }
}
