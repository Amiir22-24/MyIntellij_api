<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ✅ Utilisateur classique
        User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'api_token' => Str::random(60),
        ]);

        // ✅ Administrateur par défaut
        User::create([
            'name' => 'AdminAgriFarm',
            'email' => 'adminamiir@agrifarm.com',
            'password' => Hash::make('Admin4321'),
            'role' => 'admin',
            'api_token' => Str::random(60),
            'email_verified_at' => now(),
        ]);
    }
        
}