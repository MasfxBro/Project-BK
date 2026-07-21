<?php

namespace App\Services\Audit;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogger
{
    public function log(string $event, array $context = [], ?Request $request = null): void
    {
        $request ??= request();
        $user = $request->user();

        AuditLog::create([
            'user_id' => $user?->id,
            'event' => $event,
            'role' => $user?->role,
            'officer' => $request->session()->get(config('bk.admin_officer_session_key')),
            'context' => $context,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);
    }
}
