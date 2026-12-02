<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class PermissionMiddleware
{
    public function handle($request, Closure $next, $permission)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('superadmin.login');
        }
        if ($user->isSuperAdmin() || $user->hasPermission($permission)) {
            return $next($request);
        }
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }
        abort(403, 'You do not have permission to access this page.');
    }
}
