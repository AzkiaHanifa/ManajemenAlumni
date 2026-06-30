<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRoleAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Jika user yang login adalah kepala_sekolah, kunci akses CRUD mereka
        if (auth()->check() && auth()->user()->role === 'kepala_sekolah') {
            abort(403, 'Akses ditolak. Kepala Sekolah hanya diizinkan melihat laporan (Read-Only).');
        }

        return $next($request);
    }
}
