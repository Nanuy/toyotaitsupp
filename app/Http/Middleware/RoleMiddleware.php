<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle($request, Closure $next, ...$roles)
{
    if (!Auth::check()) {
        abort(403, 'Unauthorized');
    }
    
    $userRole = Auth::user()->role;
    
    // Jika ada multiple roles, cek apakah user role ada di salah satunya
    if (!in_array($userRole, $roles)) {
        abort(403, 'Unauthorized');
    }
    
    return $next($request);
}

}

