<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {
        // Memeriksa apakah pengguna sudah login.
        if (! $request->user()) {
            abort(403, 'Silakan login terlebih dahulu.');
        }

        // Memeriksa apakah peran pengguna sesuai.
        if (! in_array($request->user()->role, $roles, true)) {
            abort(403, 'Akses ditolak untuk peran Anda.');
        }

        return $next($request);
    }
}
