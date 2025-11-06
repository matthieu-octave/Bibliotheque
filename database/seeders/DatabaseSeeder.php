<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema; // <-- 1. Importez la façade Schema


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Book::truncate();
        Author::truncate();
        User::truncate(); // On peut vider les utilisateurs car on va les recréer
        Schema::enableForeignKeyConstraints();

        // On appelle le seeder pour créer notre utilisateur admin
        $this->call([
            UserSeeder::class,
        ]);

        // On crée les fausses données
        Author::factory(10)->create()->each(function ($author) {
            Book::factory(10)->create([
                'author_id' => $author->id,
            ]);
        });
    }
}
