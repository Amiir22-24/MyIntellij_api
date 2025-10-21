<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Harvest as Recolte;
use App\Models\User;

class RecolteSeeder extends Seeder
{
    public function run(): void
    {
        foreach (User::all() as $user) {
            Recolte::factory(2)->create(['user_id' => $user->id]);
        }
    }
}