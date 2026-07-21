<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\Major;
use App\Models\PunishmentRecord;
use App\Models\PunishmentType;
use App\Models\RewardRecord;
use App\Models\RewardType;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class RewardPunishmentInputTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_can_store_reward_and_punishment_from_one_form(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $major = Major::create(['name' => 'TEST-RPL']);
        $classroom = Classroom::create(['major_id' => $major->id, 'name' => 'X RPL 1', 'cohort' => '2026']);
        $student = Student::create(['classroom_id' => $classroom->id, 'name' => 'Budi']);
        $rewardType = RewardType::create(['name' => 'TEST Juara kelas', 'points' => 10]);
        $punishmentType = PunishmentType::create(['name' => 'TEST Terlambat', 'points' => -5]);

        $this->actingAs($user)
            ->post(route('input.store'), [
                'student_id' => $student->id,
                'recorded_on' => '2026-07-05',
                'reward_type_id' => $rewardType->id,
                'reward_description' => 'Prestasi akademik',
                'punishment_type_id' => $punishmentType->id,
                'punishment_description' => 'Datang terlambat',
            ])
            ->assertRedirect(route('input.create'));

        $this->assertDatabaseHas(RewardRecord::class, [
            'student_id' => $student->id,
            'points' => 10,
        ]);

        $this->assertDatabaseHas(PunishmentRecord::class, [
            'student_id' => $student->id,
            'points' => -5,
        ]);
    }
}
