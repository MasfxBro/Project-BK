<?php

namespace App\Support\Filters;

use Illuminate\Database\Eloquent\Builder;

class TransactionRecordFilter
{
    public function applyRewardFilters(Builder $query, array $filters): Builder
    {
        return $this->applyStudentFilters($query, $filters)
            ->when($filters['reward_type_id'] ?? null, fn (Builder $query, int|string $typeId) => $query->where('reward_type_id', $typeId));
    }

    public function applyPunishmentFilters(Builder $query, array $filters): Builder
    {
        return $this->applyStudentFilters($query, $filters)
            ->when($filters['punishment_type_id'] ?? null, fn (Builder $query, int|string $typeId) => $query->where('punishment_type_id', $typeId));
    }

    private function applyStudentFilters(Builder $query, array $filters): Builder
    {
        return $query
            ->when(
                $filters['search'] ?? null,
                fn (Builder $query, string $search) => $query->whereHas(
                    'student',
                    fn (Builder $student) => $student->whereLike('name', "%{$search}%")
                )
            )
            ->when(
                $filters['classroom_id'] ?? null,
                fn (Builder $query, int|string $classroomId) => $query->whereHas(
                    'student',
                    fn (Builder $student) => $student->where('classroom_id', $classroomId)
                )
            )
            ->when(
                $filters['major_id'] ?? null,
                fn (Builder $query, int|string $majorId) => $query->whereHas(
                    'student.classroom',
                    fn (Builder $classroom) => $classroom->where('major_id', $majorId)
                )
            )
            ->when(
                $filters['cohort'] ?? null,
                fn (Builder $query, string $cohort) => $query->whereHas(
                    'student.classroom',
                    fn (Builder $classroom) => $classroom->where('cohort', $cohort)
                )
            );
    }
}
