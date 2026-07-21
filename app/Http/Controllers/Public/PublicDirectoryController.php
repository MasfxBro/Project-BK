<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\StudentDirectoryRequest;
use App\Models\Student;
use App\Support\Cache\ReferenceDataCache;
use App\Support\Filters\StudentFilter;
use Illuminate\Contracts\View\View;

class PublicDirectoryController extends Controller
{
    public function index(StudentDirectoryRequest $request, ReferenceDataCache $referenceData, StudentFilter $studentFilter): View
    {
        $filters = $request->validated();

        $students = $studentFilter->apply(Student::query(), $filters)
            ->with(['classroom:id,major_id,name,cohort', 'classroom.major:id,name'])
            ->withSum('rewardRecords as total_reward', 'points')
            ->withSum('punishmentRecords as total_punishment', 'points')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('public.index', [
            'students' => $students,
            'classrooms' => $referenceData->classrooms(),
            'majors' => $referenceData->majors(),
            'cohorts' => $referenceData->cohorts(),
        ]);
    }

    public function show(Student $student): View
    {
        $student->load([
            'classroom:id,major_id,name,cohort',
            'classroom.major:id,name',
            'rewardRecords:id,student_id,reward_type_id,points,description,recorded_on',
            'rewardRecords.rewardType:id,name',
            'punishmentRecords:id,student_id,punishment_type_id,points,description,recorded_on',
            'punishmentRecords.punishmentType:id,name',
        ]);

        $rewardHistory = $student->rewardRecords->map(fn ($record) => [
            'date' => $record->recorded_on,
            'type' => 'Reward',
            'name' => $record->rewardType->name,
            'points' => $record->points,
            'description' => $record->description,
        ]);

        $punishmentHistory = $student->punishmentRecords->map(fn ($record) => [
            'date' => $record->recorded_on,
            'type' => 'Punishment',
            'name' => $record->punishmentType->name,
            'points' => $record->points,
            'description' => $record->description,
        ]);

        $history = $rewardHistory
            ->merge($punishmentHistory)
            ->sortByDesc('date')
            ->values();

        return view('public.show', [
            'student' => $student,
            'history' => $history,
            'totalReward' => $student->rewardRecords->sum('points'),
            'totalPunishment' => $student->punishmentRecords->sum('points'),
        ]);
    }
}
