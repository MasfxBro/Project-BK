<?php

namespace App\Http\Controllers\Admin\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MasterData\StoreRewardTypeRequest;
use App\Http\Requests\Admin\MasterData\UpdateRewardTypeRequest;
use App\Http\Requests\Admin\SearchOnlyRequest;
use App\Models\RewardType;
use App\Services\Audit\AuditLogger;
use App\Support\Cache\ReferenceDataCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RewardTypeController extends Controller
{
    public function index(SearchOnlyRequest $request): View
    {
        $filters = $request->validated();

        $rewardTypes = RewardType::query()
            ->withCount('rewardRecords')
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->where(fn ($query) => $query
                ->whereLike('name', "%{$search}%")
                ->orWhereLike('description', "%{$search}%")))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.master-data.reward-types.index', compact('rewardTypes'));
    }

    public function create(): View
    {
        return view('admin.master-data.reward-types.create');
    }

    public function store(StoreRewardTypeRequest $request, AuditLogger $auditLogger, ReferenceDataCache $referenceData): RedirectResponse
    {
        $rewardType = RewardType::create($request->validated());
        $auditLogger->log('reward_type.created', ['reward_type_id' => $rewardType->id]);
        $referenceData->flush();

        return redirect()->route('admin.reward-types.index')->with('status', 'Jenis reward berhasil ditambahkan.');
    }

    public function edit(RewardType $rewardType): View
    {
        return view('admin.master-data.reward-types.edit', compact('rewardType'));
    }

    public function update(UpdateRewardTypeRequest $request, RewardType $rewardType, AuditLogger $auditLogger, ReferenceDataCache $referenceData): RedirectResponse
    {
        $rewardType->update($request->validated());
        $auditLogger->log('reward_type.updated', ['reward_type_id' => $rewardType->id]);
        $referenceData->flush();

        return redirect()->route('admin.reward-types.index')->with('status', 'Jenis reward berhasil diperbarui.');
    }

    public function destroy(RewardType $rewardType, AuditLogger $auditLogger, ReferenceDataCache $referenceData): RedirectResponse
    {
        if ($rewardType->rewardRecords()->exists()) {
            return back()->withErrors(['delete' => 'Jenis reward masih dipakai oleh data reward.']);
        }

        $rewardTypeId = $rewardType->id;
        $rewardType->delete();
        $auditLogger->log('reward_type.deleted', ['reward_type_id' => $rewardTypeId]);
        $referenceData->flush();

        return redirect()->route('admin.reward-types.index')->with('status', 'Jenis reward berhasil dihapus permanen.');
    }
}
