<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();
        $permissions = explode('|', $permission);

        abort_if(! $user, 401, 'Unauthenticated.');

        foreach ($permissions as $ability) {
            if ($user->hasPermission($ability)) {
                return $next($request);
            }
        }

        abort(403, 'You are not allowed to access this resource.');

    }
}
