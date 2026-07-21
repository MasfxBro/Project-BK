<?php

namespace Database\Factories;

use App\Models\PunishmentType;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PunishmentRecordFactory extends Factory
{
    public function definition(): array
    {
        $punishmentType = PunishmentType::factory()->create();

        return [
            'student_id' => Student::factory(),
            'punishment_type_id' => $punishmentType->id,
            'created_by_user_id' => User::factory(),
            'points' => $punishmentType->points,
            'description' => fake()->sentence(),
            'recorded_on' => fake()->date(),
        ];
    }
}
