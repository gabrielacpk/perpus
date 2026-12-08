<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role)
    {
        // tolak kalau role user tidak sesuai
        abort_unless($request->user()?->role === $role, 403, 'Kamu tidak punya akses.');

        return $next($request);
    }
}
