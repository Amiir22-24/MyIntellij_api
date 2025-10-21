<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WeatherHistory as Meteo;
use App\Models\User;

class MeteoSeeder extends Seeder
{
    public function run(): void
    {
        foreach (User::all() as $user) {
            Meteo::factory(5)->create(['user_id' => $user->id]);
        }
    }
}