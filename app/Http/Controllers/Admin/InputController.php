<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Input\StoreRewardPunishmentInputRequest;
use App\Models\Student;
use App\Services\Audit\AuditLogger;
use App\Services\Input\RewardPunishmentInputService;
use App\Support\Cache\ReferenceDataCache;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class InputController extends Controller
{
    public function create(ReferenceDataCache $referenceData): View
    {
        return view('input.create', [
            'students' => Student::query()
                ->select(['id', 'classroom_id', 'name'])
                ->with(['classroom:id,major_id,name,cohort', 'classroom.major:id,name'])
                ->orderBy('name')
                ->get(),
            'rewardTypes' => $referenceData->rewardTypes(),
            'punishmentTypes' => $referenceData->punishmentTypes(),
        ]);
    }

    public function store(
        StoreRewardPunishmentInputRequest $request,
        RewardPunishmentInputService $inputService,
        AuditLogger $auditLogger
    ): RedirectResponse {
        $created = $inputService->create($request->validated(), $request->user()->id);

        $auditLogger->log('input.reward_punishment.created', [
            'reward_record_id' => $created['reward']?->id,
            'punishment_record_id' => $created['punishment']?->id,
            'student_id' => $request->input('student_id'),
        ], $request);

        return redirect()->route('input.create')->with('status', 'Data reward/punishment berhasil disimpan.');
    }
}
