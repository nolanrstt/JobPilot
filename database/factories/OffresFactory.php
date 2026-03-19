<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Entreprise;

class OffresFactory extends Factory
{
    public function definition(): array
    {
        // S'assure qu'il existe au moins une entreprise avant d'en choisir une
        $entreprise = Entreprise::inRandomOrder()->first() ?? Entreprise::factory()->create();

        return [
            'titre' => $this->faker->jobTitle(),
            'entreprise_id' => $entreprise->id, // 🔥 Clé étrangère correcte
            'lieu' => $this->faker->city(),
            'renumeration' => $this->faker->numberBetween(1800, 4500) . ' €',
            'contrat' => $this->faker->randomElement(['CDI', 'CDD']),
            'duree' => $this->faker->numberBetween(1, 12) . ' mois',
            'date' => $this->faker->dateTimeBetween('-30 days', 'now'),
        ];
    }
}
