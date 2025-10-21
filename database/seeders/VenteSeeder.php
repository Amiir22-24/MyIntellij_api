<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sale as Vente;
use App\Models\User;

class VenteSeeder extends Seeder
{
    public function run(): void
    {
        foreach (User::all() as $user) {
            Vente::factory(3)->create(['user_id' => $user->id]);
        }
    }
}