<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

class RapportFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'titre' => $this->faker->sentence(),
            'contenu' => $this->faker->paragraph(),
            'type' => $this->faker->randomElement(['Culture', 'Stock', 'Vente', 'Météo']),
            'fichier' => $this->faker->fileExtension(),
        ];
    }
}