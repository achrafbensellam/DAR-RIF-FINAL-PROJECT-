<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RejectBlockedAccount
{
    public function handle(Request $request, Closure $next)
    {
        // Check existing sessions before the controller and new logins after it.
        if ($request->user('web')?->is_blocked) {
            return $this->deny($request);
        }

        $response = $next($request);
        if ($request->user('web')?->is_blocked) {
            return $this->deny($request);
        }
        return $response;
    }

    private function deny(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $message = 'This account is blocked. Contact support for help.';
        if ($request->expectsJson()) {
            return response()->json(['errors'=>['email'=>[$message]],'message'=>$message],403);
        }
        return redirect()->route('login')->withErrors(['email'=>$message]);
    }
}
