<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\Audit\AuditLogger;
use App\Services\Auth\AdminOfficerSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request, AdminOfficerSession $officerSession, AuditLogger $auditLogger): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        if ($request->user()->role === UserRole::Admin->value) {
            $officerSession->put($request->only('officer_name', 'officer_class', 'officer_nis'));
        } else {
            $officerSession->forget();
        }

        $request->user()->forceFill(['last_login_at' => now()])->save();

        $auditLogger->log('auth.login', [
            'guard' => 'web',
        ], $request);

        return redirect()->route('dashboard');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request, AdminOfficerSession $officerSession, AuditLogger $auditLogger): RedirectResponse
    {
        $auditLogger->log('auth.logout', [
            'guard' => 'web',
        ], $request);

        Auth::guard('web')->logout();

        $officerSession->forget();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
