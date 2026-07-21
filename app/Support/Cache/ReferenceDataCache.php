<?php

namespace App\Support\Cache;

use App\Models\Classroom;
use App\Models\Major;
use App\Models\PunishmentType;
use App\Models\RewardType;
use Illuminate\Support\Facades\Cache;

class ReferenceDataCache
{
    private const TTL_SECONDS = 300;

    public function classrooms()
    {
        return Cache::remember('reference.classrooms.with_major', self::TTL_SECONDS, fn () => Classroom::query()
            ->select(['id', 'major_id', 'name', 'cohort'])
            ->with('major:id,name')
            ->orderBy('cohort')
            ->orderBy('name')
            ->get());
    }

    public function majors()
    {
        return Cache::remember('reference.majors', self::TTL_SECONDS, fn () => Major::query()
            ->select(['id', 'name'])
            ->orderBy('name')
            ->get());
    }

    public function cohorts()
    {
        return Cache::remember('reference.classroom_cohorts', self::TTL_SECONDS, fn () => Classroom::query()
            ->select('cohort')
            ->distinct()
            ->orderBy('cohort')
            ->pluck('cohort'));
    }

    public function rewardTypes()
    {
        return Cache::remember('reference.reward_types', self::TTL_SECONDS, fn () => RewardType::query()
            ->select(['id', 'name', 'points'])
            ->orderBy('name')
            ->get());
    }

    public function punishmentTypes()
    {
        return Cache::remember('reference.punishment_types', self::TTL_SECONDS, fn () => PunishmentType::query()
            ->select(['id', 'name', 'points'])
            ->orderBy('name')
            ->get());
    }

    public function flush(): void
    {
        Cache::forget('reference.classrooms.with_major');
        Cache::forget('reference.majors');
        Cache::forget('reference.classroom_cohorts');
        Cache::forget('reference.reward_types');
        Cache::forget('reference.punishment_types');
    }
}
