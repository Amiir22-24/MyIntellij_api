<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

class StockFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'produit' => $this->faker->word(),
            'quantite' => $this->faker->randomFloat(2, 10, 500),
            'unite' => $this->faker->randomElement(['kg', 'tonnes', 'sacs']),
            'date_entree' => $this->faker->date(),
            'date_sortie' => $this->faker->optional()->date(),
            'statut' => $this->faker->randomElement(['en stock', 'vendu', 'périmé']),
        ];
    }
}