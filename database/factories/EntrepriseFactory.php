<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Entreprise>
 */
class EntrepriseFactory extends Factory
{
    protected $model = \App\Models\Entreprise::class;

    public function definition(): array
    {
        return [
            'nom' => $this->faker->company(),
            'secteur' => $this->faker->jobTitle(),
            'ville' => $this->faker->city(),
            'site_web' => $this->faker->url(),
        ];
    }

}