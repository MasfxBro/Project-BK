<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PunishmentTypeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(3, true),
            'points' => fake()->numberBetween(-100, -1),
            'description' => fake()->sentence(),
        ];
    }
}
