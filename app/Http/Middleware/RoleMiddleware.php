<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        $userRole = strtolower(trim((string) $user?->role));
        $allowed  = array_map(fn ($r) => strtolower(trim($r)), $roles);

        if (! $user || ! in_array($userRole, $allowed, true)) {
            abort(403, 'Anda tidak punya akses ke halaman ini.');
        }

        return $next($request);
    }
}