<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class RewardTypeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(3, true),
            'points' => fake()->numberBetween(1, 100),
            'description' => fake()->sentence(),
        ];
    }
}
