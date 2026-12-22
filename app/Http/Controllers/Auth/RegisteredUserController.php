<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => strtolower(trim($request->input('email')))]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'regex:/^\\+[1-9][0-9]{7,14}$/D'],
            'country' => ['required', 'string', 'max:100'],
            'role' => ['required', 'string', 'in:client,owner'],
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
        ], [
            'phone.regex' => 'Use your country code and number without spaces, e.g. +212612345678.',
        ]);

        $user = new User();
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->phone = $data['phone'];
        $user->country = $data['country'];
        $user->password = Hash::make($data['password']);
        $user->role = $data['role'];
        $user->is_approved = $data['role'] === 'client';
        $user->is_blocked = false;
        $user->save();

        event(new Registered($user));
        // Auth::login($user);
        $request->session()->regenerate();
        $request->session()->flash(
            'status',
            'Account created successfully! Please log in.'
        );

        // $destination = route('dashboard', absolute: false);
        $destination = route('login', absolute: false);
        if ($request->expectsJson()) {
            return response()->json(['registered' => true, 'redirect' => $destination], 201);
        }

        return redirect($destination);
    }
}
