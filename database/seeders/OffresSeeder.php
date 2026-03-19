<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Offres;

class OffresSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Utilisation de la factory pour générer 20 offres
        Offres::factory()->count(6)->create();
    }
}
