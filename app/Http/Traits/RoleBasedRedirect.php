<?php

namespace App\Http\Traits;

trait RoleBasedRedirect
{
    protected function redirectBasedOnRole(): string
    {
        return route('dashboard');
    }
}
