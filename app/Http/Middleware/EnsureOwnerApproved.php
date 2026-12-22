<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOwnerApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $owner = $request->user();
        abort_unless($owner && $owner->role === 'owner' && !$owner->is_blocked, 403);

        if (!$owner->is_approved) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Owner approval required.'], 403);
            }

            return redirect()->route('owner.waiting');
        }

        return $next($request);
    }
}
