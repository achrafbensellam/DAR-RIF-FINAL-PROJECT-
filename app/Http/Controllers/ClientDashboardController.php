<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClientDashboardController extends Controller
{
    private function cover()
    {
        return DB::table('house_photos as p')->whereColumn('p.house_id', 'h.id')
            ->where('p.path', '<>', '')
            ->orderByRaw("CASE WHEN p.path = 'houses/default.jpg' THEN 1 ELSE 0 END")
            ->orderBy('p.position')->orderBy('p.id')->select('p.path')->limit(1);
    }

    public function __invoke(Request $request)
    {
        $user = $request->user();
        abort_unless($user && $user->role === 'client' && !$user->is_blocked, 403);
        $today = now('Africa/Casablanca')->toDateString();
        $firstName = preg_split('/\s+/u', trim($user->name))[0] ?: 'traveler';

        $bookings = DB::table('house_bookings as b')->where('b.user_id', $user->id);
        $total = (clone $bookings)->count();
        $confirmed = (clone $bookings)->where('b.status', 'confirmed')
            ->whereDate('b.end_date', '>=', $today);
        $upcoming = (clone $confirmed)->whereDate('b.start_date', '>=', $today)->count();
        $notifications = (clone $confirmed)->join('houses as h', 'h.id', '=', 'b.house_id')
            ->orderByDesc('b.id')->get(['b.id', 'h.title', 'b.start_date', 'b.end_date']);
        $trip = $confirmed->join('houses as h', 'h.id', '=', 'b.house_id')
            ->leftJoin('neighborhoods as n', 'n.id', '=', 'h.neighborhood_id')
            ->select('b.id', 'b.start_date', 'b.end_date', 'b.guests', 'b.nights', 'b.total', 'h.title', 'n.name as area')
            ->selectSub($this->cover(), 'cover')
            ->orderBy('b.start_date')->orderByDesc('b.id')->first();

        $homes = DB::table('houses as h')->where('h.is_published', true)
            ->where('h.is_approved', true)->select('h.id','h.title','h.price_per_night')
            ->selectSub($this->cover(), 'cover');
        $saved = (clone $homes)->join('house_user as f', 'f.house_id', '=', 'h.id')
            ->where('f.user_id', $user->id);
        $savedCount = (clone $saved)->count();
        // The original SQLite pivot has a composite key and no timestamps.
        $sqlite = DB::connection()->getDriverName() === 'sqlite';
        $favorites = $saved->orderByDesc($sqlite ? 'f.rowid' : 'h.id')->limit(3)->get();

        // Prefer neighborhoods the client has saved. Never recommend a saved home.
        $suggestion = $homes->whereNotIn('h.id', DB::table('house_user')
                ->where('user_id', $user->id)->select('house_id'))
            ->whereNotIn('h.id', (clone $bookings)->where('b.status','confirmed')
                ->whereDate('b.end_date','>=',$today)->select('b.house_id'))
            ->orderByRaw('CASE WHEN h.neighborhood_id IN (
                SELECT s.neighborhood_id FROM houses s JOIN house_user f ON f.house_id=s.id
                WHERE f.user_id=?) THEN 0 ELSE 1 END', [$user->id])
            ->orderByDesc('h.id')->first();

        $allReviews = $request->boolean('reviews');
        $reviews = DB::table('reviews as r')
            ->join('house_bookings as b','b.id','=','r.house_booking_id')
            ->join('houses as h','h.id','=','b.house_id')
            ->where('r.user_id',$user->id)->where('b.user_id',$user->id)
            ->select('r.*','h.title')->orderByDesc('r.created_at')->orderByDesc('r.id')
            ->paginate($allReviews ? 5 : 1, ['*'], 'reviews_page',
                $allReviews ? max(1, $request->integer('reviews_page', 1)) : 1)
            ->appends(['reviews'=>1])->fragment('reviews');
        if ($reviews->currentPage() > $reviews->lastPage()) {
            return to_route('client.dashboard', ['reviews'=>1]);
        }

        return response()->view('client.dashboard', compact(
            'notifications','firstName','today','total','upcoming','trip','savedCount','favorites',
            'sqlite','suggestion','reviews','allReviews'
        ))->header('Cache-Control','private, no-store');
    }
}
