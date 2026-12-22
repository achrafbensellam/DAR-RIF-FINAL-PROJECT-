<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // The existing login animation and navbar can keep using route('dashboard').
    public function index(Request $request)
    {
        $user = $request->user();
        abort_if($user->is_blocked, 403);

        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'owner' => redirect()->route('owner.dashboard'),
            'client' => redirect()->route('client.dashboard'),
            default => abort(403),
        };
    }

    public function admin(Request $request)
    {
        $user = $request->user();
        abort_unless($user->role === 'admin' && !$user->is_blocked, 403);

        $pending = DB::table('users')->where('role', 'owner')
            ->where('is_approved', false)->where('is_blocked', false);
        $stats = [
            'Users' => DB::table('users')->count(),
            'Homes' => DB::table('houses')->count(),
            'Pending owners' => $pending->count(),
        ];
        $rows = $pending->orderByDesc('id')->limit(5)->get(['name', 'country']);
        return view('dashboards.admin', compact('user', 'stats', 'rows'));
    }

    public function owner(Request $request)
    {
        $user = $request->user();
        abort_unless($user->role === 'owner' && !$user->is_blocked, 403);

        $homes = DB::table('houses')->where('user_id', $user->id);
        $stats = [
            'My homes' => $homes->count(),
            'Published & approved' => (clone $homes)->where('is_published', true)->where('is_approved', true)->count(),
            'Booking records' => DB::table('house_bookings')->whereIn('house_id', (clone $homes)->select('id'))->count(),
        ];
        $rows = $homes->orderByDesc('id')->limit(5)->get(['title', 'is_approved', 'is_published']);
        return view('dashboards.owner', compact('user', 'stats', 'rows'));
    }

    public function client(Request $request)
    {
        $user = $request->user();
        abort_unless($user->role === 'client' && !$user->is_blocked, 403);

        $bookings = DB::table('house_bookings')->where('house_bookings.user_id', $user->id);
        $stats = [
            'My bookings' => $bookings->count(),
            'Favorites' => DB::table('house_user')->where('user_id', $user->id)->count(),
            'My reviews' => DB::table('reviews')->where('user_id', $user->id)->count(),
        ];
        $rows = $bookings->join('houses', 'houses.id', '=', 'house_bookings.house_id')
            ->orderByDesc('house_bookings.id')->limit(5)
            ->get(['houses.title', 'house_bookings.start_date', 'house_bookings.end_date', 'house_bookings.status']);
        return view('dashboards.client', compact('user', 'stats', 'rows'));
    }
}

