<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        abort_unless($user && $user->role === 'admin' && !$user->is_blocked, 403);

        $sections = [
            'overview'=>'Overview', 'users'=>'Users', 'owners'=>'Owner approvals',
            'houses'=>'Houses', 'bookings'=>'Bookings', 'reviews'=>'Reviews',
            'neighborhoods'=>'Neighborhoods', 'amenities'=>'Amenities',
        ];
        $section = $request->query('section', 'overview');
        abort_unless(is_string($section) && isset($sections[$section]), 404);
        $filter = $request->query('filter');
        $queue = $request->query('queue') === 'houses' ? 'houses' : 'owners';

        $owners = DB::table('users')->where('role','owner')
            ->where('is_approved',false)->where('is_blocked',false)
            ->whereNull('owner_rejection_reason')->whereNotNull('proof_document')
            ->whereRaw("TRIM(proof_document) <> ''")
            ->select('id','name','photo','email','country','created_at')
            ->selectRaw("CASE WHEN NULLIF(TRIM(proof_document), '') IS NULL THEN 0 ELSE 1 END AS submitted")
            ->orderByDesc('submitted')->orderBy('id');
        $pending = $this->houses()->where('h.is_published',true)
            ->where('h.is_approved',false)->orderBy('h.id');
        $waiting = ['owners'=>(clone $owners)->count(), 'houses'=>(clone $pending)->count()];
        $data = compact('user','section','sections','waiting','filter','queue');

        if ($section === 'neighborhoods') {
            $data += (new AdminNeighborhoodController())->listing($request);
        } elseif ($section === 'reviews') {
            $data += (new AdminReviewController())->listing($request);
        } elseif ($section === 'bookings') {
            $data += (new AdminBookingController())->listing($request);
        } elseif ($section === 'houses') {
            $data += (new AdminHouseController())->listing($request);
        } elseif ($section === 'owners') {
            $data += (new AdminOwnerController())->listing($request);
        } elseif ($section === 'users') {
            $data += (new AdminUserController())->listing($request);
        } elseif ($section === 'overview') {
            $stats = [
                'users'=>['Total users', DB::table('users')->count()],
                'houses'=>['Published homes', DB::table('houses')->where('is_published',true)->where('is_approved',true)->count()],
                'bookings'=>['Bookings', DB::table('house_bookings')->count()],
                'reviews'=>['Reviews', DB::table('reviews')->count()],
            ];
            $requests = ['owners'=>$owners->limit(3)->get(),'houses'=>$pending->limit(3)->get()];
            $bookings = $this->bookings()->limit(5)->get();
            $activity = $this->activity();
            $data += compact('stats','requests','bookings','activity');
        } elseif ($section === 'amenities') {
            $data += (new AdminAmenityController())->listing($request);
        }
        return response()->view('admin.layout',$data)->header('Cache-Control','private, no-store');
    }

    private function cover()
    {
        return DB::table('house_photos as p')->select('p.path')->whereColumn('p.house_id','h.id')
            ->where('p.path','<>','')->orderByRaw("CASE WHEN p.path = 'houses/default.jpg' THEN 1 ELSE 0 END")
            ->orderBy('p.position')->orderBy('p.id')->limit(1);
    }

    private function houses()
    {
        return DB::table('houses as h')->leftJoin('users as u','u.id','=','h.user_id')
            ->select('h.id','h.title','h.is_published','h.is_approved','h.price_per_night','u.name')
            ->selectSub($this->cover(),'cover');
    }

    private function bookings()
    {
        return DB::table('house_bookings as b')->leftJoin('houses as h','h.id','=','b.house_id')
            ->leftJoin('users as u','u.id','=','b.user_id')
            ->select('b.id','b.start_date','b.end_date','b.status','b.total','b.guests','h.title','u.name','u.photo')
            ->selectSub($this->cover(),'cover')->orderByDesc('b.created_at')->orderByDesc('b.id');
    }

    // Count booking requests by creation month, including cancellations. Fill missing months with zero.
    private function activity(): array
    {
        $first = now()->startOfMonth()->subMonths(11);
        $month = DB::connection()->getDriverName() === 'pgsql'
            ? "TO_CHAR(created_at, 'YYYY-MM')" : 'SUBSTR(created_at,1,7)';
        $counts = DB::table('house_bookings')->where('created_at','>=',$first)
            ->where('created_at','<=',now())->selectRaw("$month as period, COUNT(*) as amount")
            ->groupByRaw($month)->pluck('amount','period');
        $series = [];
        for ($i=0; $i<12; $i++) {
            $date = $first->copy()->addMonths($i);
            $series[] = ['label'=>$date->format('M'), 'period'=>$date->format('M Y'),
                'value'=>(int) ($counts[$date->format('Y-m')] ?? 0)];
        }
        return $series;
    }
}
