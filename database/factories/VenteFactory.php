<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

class VenteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'produit' => $this->faker->word(),
            'quantite' => $this->faker->randomFloat(2, 5, 500),
            'prix_unitaire' => $this->faker->randomFloat(2, 1, 50),
            'acheteur' => $this->faker->name(),
            'date_vente' => $this->faker->date(),
        ];
    }
}