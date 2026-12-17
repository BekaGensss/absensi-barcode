<?php
// File: app/Http/Middleware/CheckRole.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            abort(403, 'Unauthorized access.');
        }

        $user = Auth::user();

        // Admin utama selalu memiliki akses penuh
        if ($user->role === 'admin') {
            return $next($request);
        }

        $menuKeys = [];
        $allowedRoles = [];

        foreach ($roles as $item) {
            if (str_starts_with($item, 'menu:')) {
                $menuKeys[] = substr($item, 5);
            } else {
                $allowedRoles[] = $item;
            }
        }

        if (!empty($menuKeys)) {
            foreach ($menuKeys as $key) {
                if ($user->hasMenuAccess($key)) {
                    return $next($request);
                }
            }
            abort(403, 'Anda tidak memiliki izin akses untuk menu ini.');
        }

        if (!in_array($user->role, $allowedRoles, true)) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
