<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MajorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement(['RPL', 'TKJ', 'DKV', 'AKL', 'OTKP']).' '.fake()->unique()->numberBetween(1, 99),
        ];
    }
}
