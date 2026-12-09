<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $key = env('ADMIN_ACCESS_KEY');

        if (!$key || !hash_equals($key, (string) $request->query('key'))) {
            abort(403, 'Akses ditolak. Parameter admin tidak valid.');
        }

        return $next($request);
    }
}

// products/create
// products/create?key=adminuts2026