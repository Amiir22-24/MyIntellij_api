<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

class CultureFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nom' => $this->faker->word(),
            'type' => $this->faker->randomElement(['Maïs', 'Riz', 'Tomate', 'Mil']),
            'date_plantation' => $this->faker->date(),
            'surface' => $this->faker->randomFloat(2, 0.5, 10),
            'etat' => $this->faker->randomElement(['en croissance', 'récolté', 'en attente']),
        ];
    }
}