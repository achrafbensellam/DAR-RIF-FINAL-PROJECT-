<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OwnerWaitingController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        if ($user->is_approved) {
            return redirect()->route('owner.dashboard');
        }

        return view('owner.waiting', compact('user'));
    }
}