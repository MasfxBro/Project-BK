<?php

namespace Database\Factories;

use App\Models\RewardType;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class RewardRecordFactory extends Factory
{
    public function definition(): array
    {
        $rewardType = RewardType::factory()->create();

        return [
            'student_id' => Student::factory(),
            'reward_type_id' => $rewardType->id,
            'created_by_user_id' => User::factory(),
            'points' => $rewardType->points,
            'description' => fake()->sentence(),
            'recorded_on' => fake()->date(),
        ];
    }
}
