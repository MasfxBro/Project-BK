<?php

namespace App\Http\Controllers\Admin\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MasterData\StoreMajorRequest;
use App\Http\Requests\Admin\MasterData\UpdateMajorRequest;
use App\Http\Requests\Admin\SearchOnlyRequest;
use App\Models\Major;
use App\Services\Audit\AuditLogger;
use App\Support\Cache\ReferenceDataCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MajorController extends Controller
{
    public function index(SearchOnlyRequest $request): View
    {
        $filters = $request->validated();

        $majors = Major::query()
            ->withCount('classrooms')
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->whereLike('name', "%{$search}%"))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.master-data.majors.index', compact('majors'));
    }

    public function create(): View
    {
        return view('admin.master-data.majors.create');
    }

    public function store(StoreMajorRequest $request, AuditLogger $auditLogger, ReferenceDataCache $referenceData): RedirectResponse
    {
        $major = Major::create($request->validated());
        $auditLogger->log('major.created', ['major_id' => $major->id]);
        $referenceData->flush();

        return redirect()->route('admin.majors.index')->with('status', 'Jurusan berhasil ditambahkan.');
    }

    public function edit(Major $major): View
    {
        return view('admin.master-data.majors.edit', compact('major'));
    }

    public function update(UpdateMajorRequest $request, Major $major, AuditLogger $auditLogger, ReferenceDataCache $referenceData): RedirectResponse
    {
        $major->update($request->validated());
        $auditLogger->log('major.updated', ['major_id' => $major->id]);
        $referenceData->flush();

        return redirect()->route('admin.majors.index')->with('status', 'Jurusan berhasil diperbarui.');
    }

    public function destroy(Major $major, AuditLogger $auditLogger, ReferenceDataCache $referenceData): RedirectResponse
    {
        if ($major->classrooms()->exists()) {
            return back()->withErrors(['delete' => 'Jurusan masih dipakai oleh data kelas.']);
        }

        $majorId = $major->id;
        $major->delete();
        $auditLogger->log('major.deleted', ['major_id' => $majorId]);
        $referenceData->flush();

        return redirect()->route('admin.majors.index')->with('status', 'Jurusan berhasil dihapus permanen.');
    }
}
