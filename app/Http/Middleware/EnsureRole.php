<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role)
    {
        $user = Session::get('user', []);
        $userRole = data_get($user, 'role') ?? (data_get($user, 'roles') ? data_get($user, 'roles.0') : null);

        if ($userRole !== $role) {
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}
