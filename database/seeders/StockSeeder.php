<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Stock;
use App\Models\User;

class StockSeeder extends Seeder
{
    public function run(): void
    {
        foreach (User::all() as $user) {
            Stock::factory(3)->create(['user_id' => $user->id]);
        }
    }
}