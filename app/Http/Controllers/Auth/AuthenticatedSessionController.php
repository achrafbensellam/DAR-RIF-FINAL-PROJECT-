<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
   public function store(LoginRequest $request): RedirectResponse|JsonResponse
{
    // Vérifier email et password
    $request->authenticate();

    // Regenerate session for security
    $request->session()->regenerate();

    // Response for JavaScript (Door animation)
    if ($request->expectsJson()) {

        $request->session()->forget('url.intended');

        return response()->json([
            'authenticated' => true,
            'redirect' => route('dashboard', absolute: false),
        ]);
    }

    // Normal login without JavaScript
    return redirect()->intended(route('dashboard', absolute: false));
}

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
