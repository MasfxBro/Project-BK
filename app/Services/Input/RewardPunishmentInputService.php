<?php

namespace App\Services\Input;

use App\Models\PunishmentRecord;
use App\Models\PunishmentType;
use App\Models\RewardRecord;
use App\Models\RewardType;
use Illuminate\Support\Facades\DB;

class RewardPunishmentInputService
{
    public function create(array $payload, int $userId): array
    {
        return DB::transaction(function () use ($payload, $userId): array {
            $created = [
                'reward' => null,
                'punishment' => null,
            ];

            if (! empty($payload['reward_type_id'])) {
                $rewardType = RewardType::findOrFail($payload['reward_type_id']);

                $created['reward'] = RewardRecord::create([
                    'student_id' => $payload['student_id'],
                    'reward_type_id' => $rewardType->id,
                    'created_by_user_id' => $userId,
                    'points' => $rewardType->points,
                    'description' => $payload['reward_description'],
                    'recorded_on' => $payload['recorded_on'],
                ]);
            }

            if (! empty($payload['punishment_type_id'])) {
                $punishmentType = PunishmentType::findOrFail($payload['punishment_type_id']);

                $created['punishment'] = PunishmentRecord::create([
                    'student_id' => $payload['student_id'],
                    'punishment_type_id' => $punishmentType->id,
                    'created_by_user_id' => $userId,
                    'points' => $punishmentType->points,
                    'description' => $payload['punishment_description'],
                    'recorded_on' => $payload['recorded_on'],
                ]);
            }

            return $created;
        });
    }
}
