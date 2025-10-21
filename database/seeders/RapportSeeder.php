<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Report as Rapport;
use App\Models\User;

class RapportSeeder extends Seeder
{
    public function run(): void
    {
        foreach (User::all() as $user) {
            Rapport::factory(2)->create(['user_id' => $user->id]);
        }
    }
}