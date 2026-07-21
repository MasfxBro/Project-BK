<?php

namespace App\Http\Controllers\Admin\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ListClassroomsRequest;
use App\Http\Requests\Admin\MasterData\StoreClassroomRequest;
use App\Http\Requests\Admin\MasterData\UpdateClassroomRequest;
use App\Models\Classroom;
use App\Services\Audit\AuditLogger;
use App\Support\Cache\ReferenceDataCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ClassroomController extends Controller
{
    public function index(ListClassroomsRequest $request, ReferenceDataCache $referenceData): View
    {
        $filters = $request->validated();

        $classrooms = Classroom::query()
            ->with('major:id,name')
            ->withCount('students')
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->whereLike('name', "%{$search}%"))
            ->when($filters['major_id'] ?? null, fn ($query, $majorId) => $query->where('major_id', $majorId))
            ->when($filters['cohort'] ?? null, fn ($query, $cohort) => $query->where('cohort', $cohort))
            ->orderBy('cohort')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.master-data.classrooms.index', [
            'classrooms' => $classrooms,
            'majors' => $referenceData->majors(),
            'cohorts' => $referenceData->cohorts(),
        ]);
    }

    public function create(ReferenceDataCache $referenceData): View
    {
        return view('admin.master-data.classrooms.create', [
            'majors' => $referenceData->majors(),
        ]);
    }

    public function store(StoreClassroomRequest $request, AuditLogger $auditLogger, ReferenceDataCache $referenceData): RedirectResponse
    {
        $classroom = Classroom::create($request->validated());
        $auditLogger->log('classroom.created', ['classroom_id' => $classroom->id]);
        $referenceData->flush();

        return redirect()->route('admin.classrooms.index')->with('status', 'Kelas berhasil ditambahkan.');
    }

    public function edit(Classroom $classroom, ReferenceDataCache $referenceData): View
    {
        return view('admin.master-data.classrooms.edit', [
            'classroom' => $classroom,
            'majors' => $referenceData->majors(),
        ]);
    }

    public function update(UpdateClassroomRequest $request, Classroom $classroom, AuditLogger $auditLogger, ReferenceDataCache $referenceData): RedirectResponse
    {
        $classroom->update($request->validated());
        $auditLogger->log('classroom.updated', ['classroom_id' => $classroom->id]);
        $referenceData->flush();

        return redirect()->route('admin.classrooms.index')->with('status', 'Kelas berhasil diperbarui.');
    }

    public function destroy(Classroom $classroom, AuditLogger $auditLogger, ReferenceDataCache $referenceData): RedirectResponse
    {
        if ($classroom->students()->exists()) {
            return back()->withErrors(['delete' => 'Kelas masih dipakai oleh data siswa.']);
        }

        $classroomId = $classroom->id;
        $classroom->delete();
        $auditLogger->log('classroom.deleted', ['classroom_id' => $classroomId]);
        $referenceData->flush();

        return redirect()->route('admin.classrooms.index')->with('status', 'Kelas berhasil dihapus permanen.');
    }
}
