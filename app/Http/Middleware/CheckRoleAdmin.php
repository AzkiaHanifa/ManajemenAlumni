<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRoleAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->role === Role::KepalaSekolah) {
            abort(403, 'Akses ditolak. Kepala Sekolah hanya diizinkan melihat laporan (Read-Only).');
        }

        return $next($request);
    }
}
