<?php

namespace App\Http\Middleware;

use Closure;

class RoleMiddleware
{
    public function handle($request, Closure $next, $role, $permission = null)
    {
        // Kiểm tra user đã đăng nhập chưa
        if(!$request->user()) {
            abort(404);
        }

        // Kiểm tra role
        if(!$request->user()->hasRole($role)) {
            abort(404);
        }

        // Kiểm tra permission nếu có
        if($permission !== null && !$request->user()->can($permission)) {
            abort(404);
        }

        return $next($request);
    }
}
