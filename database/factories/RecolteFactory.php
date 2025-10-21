<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Culture;

class RecolteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'culture_id' => Culture::factory(),
            'date_recolte' => $this->faker->date(),
            'quantite' => $this->faker->randomFloat(2, 100, 2000),
            'qualite' => $this->faker->randomElement(['Bonne', 'Moyenne', 'Faible']),
            'observation' => $this->faker->sentence(),
        ];
    }
}