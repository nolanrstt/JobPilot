<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            EntrepriseSeeder::class, // D’abord les entreprises ✅
            OffresSeeder::class,     // Ensuite les offres ✅
            CandidatSeeder::class,   // Puis les candidats (si tu veux)
        ]);
    }
}
