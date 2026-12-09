<?php

namespace Database\Seeders;

use App\Models\BuildPlan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([DifficultySeeder::class, UpgradeSeeder::class]);

        User::factory()->admin()->create(['name' => 'Admin', 'email' => 'admin@example.com']);
        $player = User::factory()->create(['name' => 'Player', 'email' => 'player@example.com']);
        BuildPlan::factory()->count(3)->for($player)->create();
    }
}