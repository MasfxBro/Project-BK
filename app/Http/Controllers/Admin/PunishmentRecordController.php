<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Input\UpdatePunishmentRecordRequest;
use App\Http\Requests\Admin\ListPunishmentRecordsRequest;
use App\Models\PunishmentRecord;
use App\Models\PunishmentType;
use App\Models\Student;
use App\Services\Audit\AuditLogger;
use App\Support\Cache\ReferenceDataCache;
use App\Support\Filters\TransactionRecordFilter;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PunishmentRecordController extends Controller
{
    public function index(ListPunishmentRecordsRequest $request, ReferenceDataCache $referenceData, TransactionRecordFilter $recordFilter): View
    {
        $filters = $request->validated();

        $punishmentRecords = $recordFilter->applyPunishmentFilters(PunishmentRecord::query(), $filters)
            ->with([
                'student:id,classroom_id,name',
                'student.classroom:id,major_id,name,cohort',
                'student.classroom.major:id,name',
                'punishmentType:id,name',
                'createdBy:id,name',
            ])
            ->latest('recorded_on')
            ->paginate(10)
            ->withQueryString();

        return view('admin.punishments.index', [
            'punishmentRecords' => $punishmentRecords,
            'punishmentTypes' => $referenceData->punishmentTypes(),
            'classrooms' => $referenceData->classrooms(),
            'majors' => $referenceData->majors(),
            'cohorts' => $referenceData->cohorts(),
        ]);
    }

    public function edit(PunishmentRecord $punishmentRecord, ReferenceDataCache $referenceData): View
    {
        return view('admin.punishments.edit', [
            'punishmentRecord' => $punishmentRecord->load([
                'student:id,classroom_id,name',
                'student.classroom:id,major_id,name,cohort',
                'student.classroom.major:id,name',
            ]),
            'students' => Student::query()
                ->select(['id', 'classroom_id', 'name'])
                ->with(['classroom:id,major_id,name,cohort', 'classroom.major:id,name'])
                ->orderBy('name')
                ->get(),
            'punishmentTypes' => $referenceData->punishmentTypes(),
        ]);
    }

    public function update(UpdatePunishmentRecordRequest $request, PunishmentRecord $punishmentRecord, AuditLogger $auditLogger): RedirectResponse
    {
        $punishmentType = PunishmentType::findOrFail($request->input('punishment_type_id'));

        $punishmentRecord->update([
            ...$request->validated(),
            'points' => $punishmentType->points,
        ]);

        $auditLogger->log('punishment_record.updated', ['punishment_record_id' => $punishmentRecord->id], $request);

        return redirect()->route('admin.punishments.index')->with('status', 'Data punishment berhasil diperbarui.');
    }

    public function destroy(PunishmentRecord $punishmentRecord, AuditLogger $auditLogger): RedirectResponse
    {
        $punishmentRecordId = $punishmentRecord->id;
        $punishmentRecord->delete();
        $auditLogger->log('punishment_record.deleted', ['punishment_record_id' => $punishmentRecordId]);

        return redirect()->route('admin.punishments.index')->with('status', 'Data punishment berhasil dihapus permanen.');
    }
}
