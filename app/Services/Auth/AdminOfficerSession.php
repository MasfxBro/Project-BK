<?php

namespace App\Services\Auth;

class AdminOfficerSession
{
    public function put(array $officer): void
    {
        session()->put(config('bk.admin_officer_session_key'), [
            'name' => $officer['officer_name'],
            'class' => $officer['officer_class'],
            'nis' => $officer['officer_nis'],
        ]);
    }

    public function get(): ?array
    {
        return session()->get(config('bk.admin_officer_session_key'));
    }

    public function forget(): void
    {
        session()->forget(config('bk.admin_officer_session_key'));
    }
}
