<?php

namespace App\Http\Controllers\Admin\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ListStudentsRequest;
use App\Http\Requests\Admin\MasterData\StoreStudentRequest;
use App\Http\Requests\Admin\MasterData\UpdateStudentRequest;
use App\Models\Student;
use App\Services\Audit\AuditLogger;
use App\Support\Cache\ReferenceDataCache;
use App\Support\Filters\StudentFilter;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(ListStudentsRequest $request, ReferenceDataCache $referenceData, StudentFilter $studentFilter): View
    {
        $filters = $request->validated();

        $students = $studentFilter->apply(Student::query(), $filters)
            ->with(['classroom:id,major_id,name,cohort', 'classroom.major:id,name'])
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.master-data.students.index', [
            'students' => $students,
            'classrooms' => $referenceData->classrooms(),
            'majors' => $referenceData->majors(),
            'cohorts' => $referenceData->cohorts(),
        ]);
    }

    public function create(ReferenceDataCache $referenceData): View
    {
        return view('admin.master-data.students.create', [
            'classrooms' => $referenceData->classrooms(),
        ]);
    }

    public function store(StoreStudentRequest $request, AuditLogger $auditLogger): RedirectResponse
    {
        $student = Student::create($request->validated());
        $auditLogger->log('student.created', ['student_id' => $student->id]);

        return redirect()->route('admin.students.index')->with('status', 'Siswa berhasil ditambahkan.');
    }

    public function edit(Student $student, ReferenceDataCache $referenceData): View
    {
        return view('admin.master-data.students.edit', [
            'student' => $student,
            'classrooms' => $referenceData->classrooms(),
        ]);
    }

    public function update(UpdateStudentRequest $request, Student $student, AuditLogger $auditLogger): RedirectResponse
    {
        $student->update($request->validated());
        $auditLogger->log('student.updated', ['student_id' => $student->id]);

        return redirect()->route('admin.students.index')->with('status', 'Siswa berhasil diperbarui.');
    }

    public function destroy(Student $student, AuditLogger $auditLogger): RedirectResponse
    {
        if ($student->rewardRecords()->exists() || $student->punishmentRecords()->exists()) {
            return back()->withErrors(['delete' => 'Siswa masih memiliki riwayat reward atau punishment.']);
        }

        $studentId = $student->id;
        $student->delete();
        $auditLogger->log('student.deleted', ['student_id' => $studentId]);

        return redirect()->route('admin.students.index')->with('status', 'Siswa berhasil dihapus permanen.');
    }
}
