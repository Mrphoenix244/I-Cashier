<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role = null)
    {
        $user = $request->user();

        if (!$user) {
            abort(403, 'Unauthenticated');
        }

        // SUPERADMIN BYPASS
        if ($user->hasRole('superadmin')) {
            return $next($request);
        }

        // CEGAH ERROR JIKA ROLE KOSONG
        if (empty($role)) {
            abort(403, 'Role not defined');
        }

        // SUPPORT MULTI ROLE (kasir|manajer)
        $roles = is_string($role)
            ? explode('|', $role)
            : (array) $role;

        $roles = array_filter(array_map('trim', $roles));

        foreach ($roles as $r) {
            if ($user->hasRole($r)) {
                return $next($request);
            }
        }

        abort(403, 'Unauthorized role');
    }
}
