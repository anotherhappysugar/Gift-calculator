<?php

namespace Database\Seeders;

use App\Models\Difficulty;
use Illuminate\Database\Seeder;

class DifficultySeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            'casual'   => 'Casual',
            'standard' => 'Standard',
            'extreme'  => 'Extreme',
        ];

        foreach ($levels as $slug => $name) {
            Difficulty::firstOrCreate(['slug' => $slug], ['name' => $name]);
        }
    }
}