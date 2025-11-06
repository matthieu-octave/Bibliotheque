<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Supprime l'utilisateur s'il existe déjà pour éviter les doublons
        User::where('email', 'matthieu.octave@gmail.com')->delete();

        // Crée votre utilisateur principal
        User::create([
            'name' => 'Matthieu OCTAVE',
            'email' => 'matthieu.octave@gmail.com',
            'password' => Hash::make('P@ssw0rd'),
        ]);
    }
}
