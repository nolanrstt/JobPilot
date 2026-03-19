<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Candidat;

class CandidatSeeder extends Seeder
{
    public function run(): void
    {
        Candidat::factory()->count(9)->create();
    }
}

