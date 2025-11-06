<?php

namespace Database\Factories;

use App\Models\Author;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(4), // Génère une phrase de 4 mots
            'publication_year' => $this->faker->year(), // Génère une année aléatoire
            'summary' => $this->faker->paragraph(3), // Génère un paragraphe de 3 phrases
            'author_id' => Author::factory(), // Crée un nouvel auteur à la volée pour ce livre
        ];
    }
}
