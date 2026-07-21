<?php

namespace App\Http\Controllers\Admin\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MasterData\StorePunishmentTypeRequest;
use App\Http\Requests\Admin\MasterData\UpdatePunishmentTypeRequest;
use App\Http\Requests\Admin\SearchOnlyRequest;
use App\Models\PunishmentType;
use App\Services\Audit\AuditLogger;
use App\Support\Cache\ReferenceDataCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PunishmentTypeController extends Controller
{
    public function index(SearchOnlyRequest $request): View
    {
        $filters = $request->validated();

        $punishmentTypes = PunishmentType::query()
            ->withCount('punishmentRecords')
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->where(fn ($query) => $query
                ->whereLike('name', "%{$search}%")
                ->orWhereLike('description', "%{$search}%")))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.master-data.punishment-types.index', compact('punishmentTypes'));
    }

    public function create(): View
    {
        return view('admin.master-data.punishment-types.create');
    }

    public function store(StorePunishmentTypeRequest $request, AuditLogger $auditLogger, ReferenceDataCache $referenceData): RedirectResponse
    {
        $punishmentType = PunishmentType::create($request->validated());
        $auditLogger->log('punishment_type.created', ['punishment_type_id' => $punishmentType->id]);
        $referenceData->flush();

        return redirect()->route('admin.punishment-types.index')->with('status', 'Jenis punishment berhasil ditambahkan.');
    }

    public function edit(PunishmentType $punishmentType): View
    {
        return view('admin.master-data.punishment-types.edit', compact('punishmentType'));
    }

    public function update(UpdatePunishmentTypeRequest $request, PunishmentType $punishmentType, AuditLogger $auditLogger, ReferenceDataCache $referenceData): RedirectResponse
    {
        $punishmentType->update($request->validated());
        $auditLogger->log('punishment_type.updated', ['punishment_type_id' => $punishmentType->id]);
        $referenceData->flush();

        return redirect()->route('admin.punishment-types.index')->with('status', 'Jenis punishment berhasil diperbarui.');
    }

    public function destroy(PunishmentType $punishmentType, AuditLogger $auditLogger, ReferenceDataCache $referenceData): RedirectResponse
    {
        if ($punishmentType->punishmentRecords()->exists()) {
            return back()->withErrors(['delete' => 'Jenis punishment masih dipakai oleh data punishment.']);
        }

        $punishmentTypeId = $punishmentType->id;
        $punishmentType->delete();
        $auditLogger->log('punishment_type.deleted', ['punishment_type_id' => $punishmentTypeId]);
        $referenceData->flush();

        return redirect()->route('admin.punishment-types.index')->with('status', 'Jenis punishment berhasil dihapus permanen.');
    }
}
