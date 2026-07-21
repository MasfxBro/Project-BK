<?php

namespace Database\Factories;

use App\Models\Major;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClassroomFactory extends Factory
{
    public function definition(): array
    {
        return [
            'major_id' => Major::factory(),
            'name' => fake()->randomElement(['X', 'XI', 'XII']).' '.fake()->numberBetween(1, 9),
            'cohort' => (string) fake()->numberBetween(2024, 2028),
        ];
    }
}
