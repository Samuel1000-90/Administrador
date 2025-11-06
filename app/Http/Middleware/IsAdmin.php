<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        if (!$user || !$user->is_admin) { // adapta el atributo (is_admin, role, etc.)
            abort(403, 'Acceso no autorizado.');
        }
        return $next($request);
    }
}
