<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login dulu.');
        }

        if (!in_array(auth::user()->role, $roles)) {
            abort(403, 'Akses ditolak: role tidak diizinkan.');
        }

        return $next($request);
    }
}
