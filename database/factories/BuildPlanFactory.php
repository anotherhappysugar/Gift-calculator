<?php

namespace Database\Factories;

use App\Enums\RoomType;
use App\Models\Difficulty;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\BuildPlan>
 */
class BuildPlanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id'       => User::factory(),
            'difficulty_id' => Difficulty::inRandomOrder()->value('id'),
            'name'          => fake()->words(2, true) . ' run',
            'room_type'     => fake()->randomElement(RoomType::cases()),
            'player_count'  => fake()->numberBetween(1, 4),
        ];
    }
}