<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AuthorFactory extends Factory
{
    public function definition(): array
    {
        return [
            // Génère un nom de personne réaliste
            'name' => $this->faker->name(),
        ];
    }
}
