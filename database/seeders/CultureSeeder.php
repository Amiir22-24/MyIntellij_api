<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Crop as Culture;
use App\Models\User;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        foreach (User::all() as $user) {
            Culture::factory(3)->create(['user_id' => $user->id]);
        }
    }
}