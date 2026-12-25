<?php

namespace App\Http\Controllers;

use App\Models\{House, HouseBooking};
use App\Services\BookingClock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Gate};
use Illuminate\Validation\ValidationException;

class OwnerBookingController extends Controller
{
    public function index(Request $request)
    {
        $owner = $request->user()->id;
        $filter = $request->validate([
            'house'=>['nullable','integer','min:1'],
            'month'=>['nullable','date_format:Y-m'],
            'status'=>['nullable','in:pending,confirmed,refused,completed,cancelled,all'],
            'q'=>['nullable','string','max:100'],
            'selected'=>['nullable','integer','min:1'],
            'page'=>['nullable','integer','min:1'],
        ]);
        $homes = House::where('user_id',$owner)->orderBy('title')->pluck('title','id');
        if (!empty($filter['house'])) {
            abort_unless($homes->has($filter['house']), 403);
        }

        BookingClock::sync($owner);
        $query = HouseBooking::whereHas('house', fn($q) => $q->where('user_id',$owner));
        if (!empty($filter['house'])) {
            $query->where('house_id',$filter['house']);
        }
        if (!empty($filter['month'])) {
            $from = new \DateTimeImmutable($filter['month'].'-01');
            $query->where('start_date','>=',$from->format('Y-m-d'))
                ->where('start_date','<',$from->modify('+1 month')->format('Y-m-d'));
        }
        $term = trim($filter['q'] ?? '');
        if ($term !== '') {
            $query->where(function ($group) use ($term) {
                $group->whereHas('user',fn($u) => $u->where('name','like',"%$term%"))
                    ->orWhereHas('house',fn($h) => $h->where('title','like',"%$term%"));
                if (ctype_digit(ltrim($term,'#'))) {
                    $group->orWhere('id', ltrim($term,'#'));
                }
            });
        }
        $counts = (clone $query)->selectRaw('status, count(*) as qty')->groupBy('status')->pluck('qty','status')->all();
        $status = $filter['status'] ?? (isset($counts['pending']) ? 'pending' : 'all');
        if ($status !== 'all') {
            $query->where('status',$status);
        }
        $params = array_filter([
            'house'=>$filter['house'] ?? null, 'month'=>$filter['month'] ?? null,
            'q'=>$term, 'status'=>$status,
        ], fn($v) => $v !== '' && $v !== null);
        $bookings = $query->with(['user:id,name,photo','house:id,title,user_id',
            'house.photos'=>fn($q) => $q->orderBy('position')])
            ->orderByRaw("CASE WHEN status='pending' THEN 0 ELSE 1 END")
            ->orderByRaw("CASE WHEN status='pending' THEN created_at END ASC")
            ->orderByDesc('id')->paginate(6)->appends($params)->fragment('booking-list');
        $chosen = $bookings->getCollection()->firstWhere('id',$filter['selected'] ?? 0) ?? $bookings->first();
        return view('owner.bookings', compact('bookings','chosen','counts','params','homes','status'));
    }

    public function confirm(HouseBooking $booking)
    {
        return $this->change($booking, 'confirm');
    }

    public function refuse(HouseBooking $booking)
    {
        return $this->change($booking, 'refuse');
    }

    public function deposit(HouseBooking $booking)
    {
        return $this->change($booking, 'deposit');
    }

    private function change(HouseBooking $booking, string $action)
    {
        Gate::authorize('manage-house', $booking->house()->firstOrFail());
        $message = DB::transaction(function () use ($booking, $action) {
            // Lock the house first, in the same order as PublicStayController.
            if (DB::connection()->getDriverName() === 'sqlite') {
                DB::table('houses')->where('id',$booking->house_id)->update(['id'=>DB::raw('id')]);
            }
            $house = House::lockForUpdate()->findOrFail($booking->house_id);
            Gate::authorize('manage-house', $house);
            $row = DB::table('house_bookings')->where('id',$booking->id)
                ->where('house_id',$house->id)->lockForUpdate()->first();
            abort_unless($row,404);
            $now = now();
            $today = now('Africa/Casablanca')->toDateString();
            $target = DB::table('house_bookings')->where('id',$row->id);
            if ($action === 'deposit') {
                if ($row->status !== 'confirmed' || $row->deposit_paid_at !== null ||
                    substr($row->end_date,0,10) < $today || $row->deposit <= 0) {
                    $this->reject('This deposit cannot be recorded. Refresh the booking.');
                }
                $target->update(['deposit_paid_at'=>$now, 'updated_at'=>$now]);
                return 'Deposit receipt recorded.';
            }
            if ($row->status !== 'pending') {
                $this->reject('This request is no longer pending.');
            }
            if (!$row->created_at || $row->created_at <= $now->copy()->subHours(48)->toDateTimeString()) {
                $target->update(['status'=>'refused','updated_at'=>$now]);
                return null;
            }
            if ($action === 'confirm') {
                if (substr($row->start_date,0,10) < $today) {
                    $this->reject('Check-in has passed. Decline this request instead.');
                }
                $overlap = fn($table) => DB::table($table)->where('house_id',$house->id)
                    ->where('start_date','<',$row->end_date)->where('end_date','>',$row->start_date);
                $conflict = $overlap('house_bookings')->where('id','!=',$row->id)
                    ->where(fn($q) => $q->where('status','confirmed')->orWhere(fn($p) =>
                        $p->where('status','pending')->where('created_at','>',$now->copy()->subHours(48))));
                if ($conflict->exists() || $overlap('blocked_dates')->exists()) {
                    $this->reject('A reservation or blocked date overlaps this stay.');
                }
            }
            $state = $action === 'confirm' ? 'confirmed' : 'refused';
            $target->update(['status'=>$state,'updated_at'=>$now]);
            return $state === 'confirmed' ? 'Booking confirmed' : 'Booking declined';
        }, 3);

        if (!$message) {
            $this->reject('The 48-hour deadline passed. The request was declined automatically.');
        }
        if ($action !== 'deposit' && request()->boolean('from_dashboard')) {
            return to_route('owner.dashboard')->withFragment('requests');
        }
        $status = $action === 'refuse' ? 'refused' : 'confirmed';
        // Keep the changed row selected even when it belongs on a later page.
        $ownerId = $booking->house->user_id;
        $newer = HouseBooking::whereHas('house', fn($q) => $q->where('user_id',$ownerId))
            ->where('status',$status)->where('id','>',$booking->id)->count();
        return to_route('owner.bookings.index', [
            'status'=>$status, 'selected'=>$booking->id, 'page'=>intdiv($newer,6)+1,
        ])->with('booking_notice',$message);
    }

    private function reject(string $message): never
    {
        throw ValidationException::withMessages(['booking'=>$message]);
    }
}
