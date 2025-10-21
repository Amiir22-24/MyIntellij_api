<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profile;
use App\Models\User;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        foreach (User::all() as $user) {
            Profile::factory()->create(['user_id' => $user->id]);
        }
    }
}