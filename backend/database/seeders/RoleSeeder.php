<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['porteur', 'contributeur', 'admin'] as $r) {
            Role::firstOrCreate(['libelle_role' => $r]);
        }
    }
}
