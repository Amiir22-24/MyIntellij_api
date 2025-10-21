<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

class MeteoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'date' => $this->faker->date(),
            'temperature' => $this->faker->randomFloat(1, 20, 40),
            'humidite' => $this->faker->numberBetween(30, 90),
            'pluie' => $this->faker->boolean(),
            'description' => $this->faker->sentence(),
        ];
    }
}