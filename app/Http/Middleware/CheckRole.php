<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        $userRole = strtolower((string) ($user?->role ?? ''));
        $allowedRoles = array_map('strtolower', $roles);

        if (! $user || ! in_array($userRole, $allowedRoles, true)) {
            abort(403, 'Unauthorized action for your role.');
        }

        return $next($request);
    }
}
