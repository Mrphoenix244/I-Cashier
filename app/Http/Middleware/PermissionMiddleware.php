<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PermissionMiddleware
{
    public function handle(Request $request, Closure $next, $permission = null)
    {
        $user = $request->user();

        if (!$user) {
            abort(403, 'Unauthenticated');
        }

        // SUPERADMIN BYPASS
        if ($user->hasRole('superadmin')) {
            return $next($request);
        }

        // CEGAH ERROR KALAU NULL
        if (empty($permission)) {
            abort(403, 'Permission not defined');
        }

        // SUPPORT MULTIPLE PERMISSION
        $permissions = is_string($permission)
            ? explode('|', $permission)
            : (array) $permission;

        foreach ($permissions as $perm) {

            $perm = trim($perm);

            if ($user->hasPermissionTo($perm)) {
                return $next($request);
            }
        }

        abort(403, 'Unauthorized permission');
    }
}
