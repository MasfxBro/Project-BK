<?php

namespace App\Support\Filters;

use Illuminate\Database\Eloquent\Builder;

class StudentFilter
{
    public function apply(Builder $query, array $filters, bool $includeSearch = true): Builder
    {
        return $query
            ->when(
                $includeSearch && ($filters['search'] ?? null),
                fn (Builder $query, string $search) => $query->whereLike('name', "%{$search}%")
            )
            ->when(
                $filters['classroom_id'] ?? null,
                fn (Builder $query, int|string $classroomId) => $query->where('classroom_id', $classroomId)
            )
            ->when(
                $filters['major_id'] ?? null,
                fn (Builder $query, int|string $majorId) => $query->whereHas(
                    'classroom',
                    fn (Builder $classroom) => $classroom->where('major_id', $majorId)
                )
            )
            ->when(
                $filters['cohort'] ?? null,
                fn (Builder $query, string $cohort) => $query->whereHas(
                    'classroom',
                    fn (Builder $classroom) => $classroom->where('cohort', $cohort)
                )
            );
    }
}
