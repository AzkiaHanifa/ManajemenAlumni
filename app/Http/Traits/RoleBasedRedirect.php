<?php

namespace App\Http\Traits;

trait RoleBasedRedirect
{
    protected function redirectBasedOnRole(): string
    {
        $user = auth()->user();

        if ($user->hasRole('Administrator')) {
            return route('admin.dashboard');
        }

        if ($user->hasRole('Operator')) {
            return route('operator.dashboard');
        }

        if ($user->hasRole('Kepala Sekolah')) {
            return route('principal.dashboard');
        }

        if ($user->hasRole('Alumni')) {
            return route('alumni.dashboard');
        }

        return route('dashboard');
    }
}
