<?php

namespace App\Http\Controllers;

use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ClientTripController extends Controller
{
    private const ZONE = 'Africa/Casablanca';

    private function today(): string
    {
        return now(self::ZONE)->toDateString();
    }

    private function owned(int $userId)
    {
        return DB::table('house_bookings')->where('user_id', $userId);
    }

    // Keep the same deadlines as BookingClock even when schedule:work is offline.
    private function refresh(int $userId): void
    {
        $this->owned($userId)->where('status','pending')->where('created_at','<=',now()->subHours(48))
            ->update(['status'=>'refused','updated_at'=>now()]);
        $this->owned($userId)->where('status','confirmed')->where('end_date','<',$this->today())
            ->update(['status'=>'completed','updated_at'=>now()]);
    }

    private function days(string $start): int
    {
        $zone = new DateTimeZone(self::ZONE);
        $today = new DateTimeImmutable($this->today(), $zone);
        return (int) $today->diff(new DateTimeImmutable(substr($start,0,10), $zone))->format('%r%a');
    }

    private function policy(object $trip): string
    {
        if (!$trip->deposit_paid_at || $trip->deposit <= 0) {
            return 'unpaid';
        }
        return $this->days($trip->start_date) >= 14 ? 'refundable' : 'forfeit';
    }

    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $this->refresh($userId);
        $tab = $request->query('tab', 'all');
        $statuses = [
            'all'=>[], 'upcoming'=>['confirmed'], 'pending'=>['pending'],
            'past'=>['completed'], 'cancelled'=>['cancelled','refused'],
        ];
        abort_unless(is_string($tab) && isset($statuses[$tab]), 404);

        $query = DB::table('house_bookings as b')
            ->join('houses as h','h.id','=','b.house_id')
            ->leftJoin('neighborhoods as n','n.id','=','h.neighborhood_id')
            ->where('b.user_id',$userId)
            ->select('b.*','h.title','n.name as area')
            ->selectRaw("CASE WHEN b.status = 'confirmed' THEN h.address ELSE NULL END AS exact_address")
            ->selectSub(DB::table('house_photos as p')->select('p.path')
                ->whereColumn('p.house_id','b.house_id')
                ->orderByRaw("CASE WHEN p.path = 'houses/default.jpg' THEN 1 ELSE 0 END")
                ->orderBy('p.position')->orderBy('p.id')->limit(1), 'cover');
        if ($tab !== 'all') {
            $query->whereIn('b.status',$statuses[$tab]);
        }

        $trips = $query->orderByRaw("CASE b.status WHEN 'confirmed' THEN 0 WHEN 'pending' THEN 1 ELSE 2 END")
            ->orderByRaw("CASE WHEN b.status IN ('confirmed','pending') THEN b.start_date END ASC")
            ->orderByDesc('b.start_date')->orderByDesc('b.id')
            ->paginate(7)->appends(['tab'=>$tab]);

        $reviews = DB::table('reviews')->where('user_id',$userId)
            ->whereIn('house_booking_id',$trips->getCollection()->pluck('id'))
            ->get()->keyBy('house_booking_id');
        foreach ($trips as $trip) {
            $trip->review = $reviews->get($trip->id);
            $trip->days = $this->days($trip->start_date);
            $trip->policy = $this->policy($trip);
            $trip->canCancel = in_array($trip->status,['pending','confirmed'],true) && $trip->days > 0;
            $trip->canReview = $trip->status === 'completed' && substr($trip->end_date,0,10) < $this->today() && !$trip->review;
        }
        return response()->view('client.trips', compact('trips','tab'))->header('Cache-Control','private, no-store');
    }

    // SQLite needs a write lock before the read. Other databases lock the booking row.
    private function locked(int $userId, int $id): object
    {
        $query = $this->owned($userId)->where('id',$id);
        if (DB::connection()->getDriverName() === 'sqlite') {
            (clone $query)->update(['id'=>DB::raw('id')]);
        }
        $trip = $query->lockForUpdate()->first();
        abort_unless($trip,404);
        return $trip;
    }

    public function cancel(Request $request, int $trip)
    {
        $data = $request->validate([
            'confirm_cancel'=>['accepted'],
            'policy'=>['required','in:unpaid,refundable,forfeit'],
            'state'=>['required','in:pending,confirmed'],
        ]);
        $userId = $request->user()->id;
        $this->refresh($userId);
        $message = DB::transaction(function () use ($userId,$trip,$data) {
            $row = $this->locked($userId,$trip);
            $policy = $this->policy($row);
            if ($row->status !== $data['state'] || $this->days($row->start_date) <= 0 ||
                $policy !== $data['policy'] ||
                ($row->status === 'pending' && $row->created_at <= now()->subHours(48)->toDateTimeString())) {
                throw ValidationException::withMessages(['trip'=>'This trip or its refund terms changed. Review the latest details before cancelling.']);
            }
            $this->owned($userId)->where('id',$trip)->update(['status'=>'cancelled','updated_at'=>now()]);
            return match ($policy) {
                'refundable'=>'Your deposit is refundable. Contact your host to arrange repayment.',
                'forfeit'=>'The deposit is non-refundable.',
                default=>'No deposit payment was recorded.',
            };
        },3);
        return to_route('trips.index',['tab'=>'cancelled'])->with('trip_notice',"Booking #$trip cancelled. ".$message);
    }

    public function review(Request $request, int $trip)
    {
        $userId = $request->user()->id;
        if (is_string($request->input('comment'))) {
            $request->merge(['comment'=>trim($request->input('comment'))]);
        }
        $data = $request->validate([
            'rating'=>['required','integer','between:1,5'],
            'comment'=>['required','string','max:2000'],
        ]);
        $this->refresh($userId);
        DB::transaction(function () use ($userId,$trip,$data) {
            $row = $this->locked($userId,$trip);
            if ($row->status !== 'completed' || substr($row->end_date,0,10) >= $this->today()) {
                throw ValidationException::withMessages(['trip'=>'You can only review a completed stay.']);
            }
            if (DB::table('reviews')->where('house_booking_id',$trip)->exists()) {
                throw ValidationException::withMessages(['trip'=>'This stay already has a review.']);
            }
            DB::table('reviews')->insert($data + [
                'house_booking_id'=>$trip,'user_id'=>$userId,'created_at'=>now(),'updated_at'=>now(),
            ]);
        },3);
        return to_route('trips.index',['tab'=>'past'])->with('trip_notice','Thank you. Your review has been published.');
    }
}
