<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // auth runs first. Only active users with an allowed role can continue.
        abort_if(!$user || $user->is_blocked, 403);
        abort_unless(in_array($user->role, $roles, true), 403);

        return $next($request);
    }
}
