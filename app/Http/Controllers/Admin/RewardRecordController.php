<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Input\UpdateRewardRecordRequest;
use App\Http\Requests\Admin\ListRewardRecordsRequest;
use App\Models\RewardRecord;
use App\Models\RewardType;
use App\Models\Student;
use App\Services\Audit\AuditLogger;
use App\Support\Cache\ReferenceDataCache;
use App\Support\Filters\TransactionRecordFilter;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RewardRecordController extends Controller
{
    public function index(ListRewardRecordsRequest $request, ReferenceDataCache $referenceData, TransactionRecordFilter $recordFilter): View
    {
        $filters = $request->validated();

        $rewardRecords = $recordFilter->applyRewardFilters(RewardRecord::query(), $filters)
            ->with([
                'student:id,classroom_id,name',
                'student.classroom:id,major_id,name,cohort',
                'student.classroom.major:id,name',
                'rewardType:id,name',
                'createdBy:id,name',
            ])
            ->latest('recorded_on')
            ->paginate(10)
            ->withQueryString();

        return view('admin.rewards.index', [
            'rewardRecords' => $rewardRecords,
            'rewardTypes' => $referenceData->rewardTypes(),
            'classrooms' => $referenceData->classrooms(),
            'majors' => $referenceData->majors(),
            'cohorts' => $referenceData->cohorts(),
        ]);
    }

    public function edit(RewardRecord $rewardRecord, ReferenceDataCache $referenceData): View
    {
        return view('admin.rewards.edit', [
            'rewardRecord' => $rewardRecord->load([
                'student:id,classroom_id,name',
                'student.classroom:id,major_id,name,cohort',
                'student.classroom.major:id,name',
            ]),
            'students' => Student::query()
                ->select(['id', 'classroom_id', 'name'])
                ->with(['classroom:id,major_id,name,cohort', 'classroom.major:id,name'])
                ->orderBy('name')
                ->get(),
            'rewardTypes' => $referenceData->rewardTypes(),
        ]);
    }

    public function update(UpdateRewardRecordRequest $request, RewardRecord $rewardRecord, AuditLogger $auditLogger): RedirectResponse
    {
        $rewardType = RewardType::findOrFail($request->input('reward_type_id'));

        $rewardRecord->update([
            ...$request->validated(),
            'points' => $rewardType->points,
        ]);

        $auditLogger->log('reward_record.updated', ['reward_record_id' => $rewardRecord->id], $request);

        return redirect()->route('admin.rewards.index')->with('status', 'Data reward berhasil diperbarui.');
    }

    public function destroy(RewardRecord $rewardRecord, AuditLogger $auditLogger): RedirectResponse
    {
        $rewardRecordId = $rewardRecord->id;
        $rewardRecord->delete();
        $auditLogger->log('reward_record.deleted', ['reward_record_id' => $rewardRecordId]);

        return redirect()->route('admin.rewards.index')->with('status', 'Data reward berhasil dihapus permanen.');
    }
}
