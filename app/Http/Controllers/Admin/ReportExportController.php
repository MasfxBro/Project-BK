<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Reports\PunishmentExportRequest;
use App\Http\Requests\Admin\Reports\RewardExportRequest;
use App\Http\Requests\Admin\Reports\StudentExportRequest;
use App\Models\PunishmentRecord;
use App\Models\RewardRecord;
use App\Models\Student;
use App\Services\Audit\AuditLogger;
use App\Support\Exports\PunishmentRecordsExport;
use App\Support\Exports\RewardRecordsExport;
use App\Support\Exports\StudentRecapExport;
use App\Support\Filters\StudentFilter;
use App\Support\Filters\TransactionRecordFilter;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class ReportExportController extends Controller
{
    public function studentsPdf(StudentExportRequest $request, AuditLogger $auditLogger, StudentFilter $studentFilter): Response
    {
        $filters = $request->validated();
        $auditLogger->log('export.students.pdf', ['filters' => $filters], $request);

        $students = $this->studentRecapRows($filters, $studentFilter);

        return Pdf::loadView('exports.students', [
            'groupedStudents' => $students->groupBy([
                fn (Student $student) => $student->classroom->cohort,
                fn (Student $student) => $student->classroom->name,
            ]),
        ])->download('rekap-siswa.pdf');
    }

    public function studentsExcel(
        StudentExportRequest $request,
        AuditLogger $auditLogger,
        StudentFilter $studentFilter
    ): BinaryFileResponse {
        $filters = $request->validated();
        $auditLogger->log('export.students.excel', ['filters' => $filters], $request);

        return Excel::download(new StudentRecapExport($filters, $studentFilter), 'rekap-siswa.xlsx');
    }

    private function studentRecapRows(array $filters, StudentFilter $studentFilter)
    {
        return $studentFilter->apply(Student::query(), $filters, includeSearch: false)
            ->select(['id', 'classroom_id', 'name'])
            ->with(['classroom:id,major_id,name,cohort', 'classroom.major:id,name'])
            ->withSum('rewardRecords as total_reward', 'points')
            ->withSum('punishmentRecords as total_punishment', 'points')
            ->get()
            ->sortBy([
                fn (Student $student) => $student->classroom->cohort,
                fn (Student $student) => $student->classroom->name,
                fn (Student $student) => $student->name,
            ])
            ->values();
    }

    public function rewardsPdf(RewardExportRequest $request, AuditLogger $auditLogger, TransactionRecordFilter $recordFilter): Response
    {
        $filters = $request->validated();
        $auditLogger->log('export.rewards.pdf', ['filters' => $filters], $request);

        $records = $recordFilter->applyRewardFilters(RewardRecord::query(), $filters)
            ->select(['id', 'student_id', 'reward_type_id', 'points', 'description', 'recorded_on'])
            ->with(['student:id,classroom_id,name', 'student.classroom:id,major_id,name,cohort', 'student.classroom.major:id,name', 'rewardType:id,name'])
            ->latest('recorded_on')
            ->get();

        return Pdf::loadView('exports.rewards', compact('records'))->download('rekap-reward.pdf');
    }

    public function rewardsExcel(
        RewardExportRequest $request,
        AuditLogger $auditLogger,
        TransactionRecordFilter $recordFilter
    ): BinaryFileResponse {
        $filters = $request->validated();
        $auditLogger->log('export.rewards.excel', ['filters' => $filters], $request);

        return Excel::download(new RewardRecordsExport($filters, $recordFilter), 'rekap-reward.xlsx');
    }

    public function punishmentsPdf(PunishmentExportRequest $request, AuditLogger $auditLogger, TransactionRecordFilter $recordFilter): Response
    {
        $filters = $request->validated();
        $auditLogger->log('export.punishments.pdf', ['filters' => $filters], $request);

        $records = $recordFilter->applyPunishmentFilters(PunishmentRecord::query(), $filters)
            ->select(['id', 'student_id', 'punishment_type_id', 'points', 'description', 'recorded_on'])
            ->with(['student:id,classroom_id,name', 'student.classroom:id,major_id,name,cohort', 'student.classroom.major:id,name', 'punishmentType:id,name'])
            ->latest('recorded_on')
            ->get();

        return Pdf::loadView('exports.punishments', compact('records'))->download('rekap-punishment.pdf');
    }

    public function punishmentsExcel(
        PunishmentExportRequest $request,
        AuditLogger $auditLogger,
        TransactionRecordFilter $recordFilter
    ): BinaryFileResponse {
        $filters = $request->validated();
        $auditLogger->log('export.punishments.excel', ['filters' => $filters], $request);

        return Excel::download(new PunishmentRecordsExport($filters, $recordFilter), 'rekap-punishment.xlsx');
    }
}
