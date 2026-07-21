<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SearchOnlyRequest;
use App\Models\AuditLog;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(SearchOnlyRequest $request): View
    {
        $filters = $request->validated();

        $auditLogs = AuditLog::query()
            ->select(['id', 'user_id', 'event', 'role', 'officer', 'created_at'])
            ->with('user:id,name')
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->whereLike('event', "%{$search}%"))
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.audit-logs.index', compact('auditLogs'));
    }
}
