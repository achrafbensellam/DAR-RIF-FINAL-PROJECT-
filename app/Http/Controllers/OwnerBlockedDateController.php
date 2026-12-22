<?php

namespace App\Http\Controllers;

use App\Models\House;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class OwnerBlockedDateController extends Controller
{
    private function today(): string
    {
        return now('Africa/Casablanca')->toDateString();
    }

    private function bookings(int $id)
    {
        return DB::table('house_bookings')->where('house_id', $id)
            ->where(function ($query) {
                $query->where('status', 'confirmed')
                    ->orWhere(fn ($hold) => $hold->where('status', 'pending')
                        ->where('created_at', '>', now()->subHours(48)));
            });
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'house' => ['nullable', 'integer', 'min:1'],
            'month' => ['nullable', 'date_format:Y-m'],
        ]);
        $homes = House::where('user_id', $request->user()->id)
            ->orderBy('title')->orderBy('id')->get(['id','title','user_id','neighborhood_id']);
        $house = isset($filters['house']) ? $homes->firstWhere('id', (int) $filters['house']) : $homes->first();
        abort_if(isset($filters['house']) && !$house, 404);
        $today = $this->today();
        $month = max(substr($today, 0, 7), $filters['month'] ?? '');
        $blocks = collect();
        $ranges = [];
        $cover = null;
        $area = null;
        if ($house) {
            Gate::authorize('manage-house', $house);
            $cover = DB::table('house_photos')->where('house_id', $house->id)
                ->whereNotNull('path')->where('path','!=','')
                ->orderByRaw("CASE WHEN path = 'houses/default.jpg' THEN 1 ELSE 0 END")
                ->orderBy('position')->orderBy('id')->value('path');
            $area = DB::table('neighborhoods')->where('id',$house->neighborhood_id)->value('name');
            $blocks = DB::table('blocked_dates')->where('house_id',$house->id)
                ->where('end_date','>',$today)->orderBy('start_date')->get();
            foreach ($blocks as $block) {
                $ranges[] = [$block->start_date, $block->end_date, 'blocked'];
            }
            $bookings = $this->bookings($house->id)->where('end_date','>',$today)
                ->get(['start_date','end_date','status','created_at']);
            foreach ($bookings as $booking) {
                $expiry = $booking->status === 'pending'
                    ? \Carbon\Carbon::parse($booking->created_at)->getTimestamp() + 48 * 3600 : null;
                $ranges[] = [$booking->start_date, $booking->end_date, $booking->status, $expiry];
            }
        }
        return view('owner.blocked-dates', compact('homes','house','area','cover','today','month','blocks','ranges'));
    }

    private function lockHome(House $house): House
    {
        // Use the same lock order as the public booking and owner confirmation controllers.
        if (DB::connection()->getDriverName() === 'sqlite') {
            DB::table('houses')->where('id', $house->id)->update(['id'=>DB::raw('id')]);
        }
        $current = House::lockForUpdate()->findOrFail($house->id);
        Gate::authorize('manage-house', $current);
        return $current;
    }

    public function store(Request $request, House $house)
    {
        Gate::authorize('manage-house', $house);
        $data = $request->validate([
            'start_date'=>['required','date_format:Y-m-d','after_or_equal:'.$this->today()],
            'end_date'=>['required','date_format:Y-m-d','after:start_date'],
            'reason'=>['nullable','string','max:255'],
        ]);
        $start = $data['start_date'];
        $end = $data['end_date'];

        DB::transaction(function () use ($house, $start, $end, $data) {
            $home = $this->lockHome($house);
            // Half-open range. A booking may start on the first available date.
            $overlap = fn ($query) => $query->where('start_date','<',$end)
                ->where('end_date','>',$start)->exists();
            if ($overlap($this->bookings($home->id))) {
                throw ValidationException::withMessages(['start_date'=>'An active booking overlaps these nights. Please select different dates.']);
            }
            if ($overlap(DB::table('blocked_dates')->where('house_id',$home->id))) {
                throw ValidationException::withMessages(['start_date'=>'Some of these nights are already blocked.']);
            }
            DB::table('blocked_dates')->insert([
                'house_id'=>$home->id, 'start_date'=>$start, 'end_date'=>$end,
                'reason'=>$data['reason'] ?? null, 'created_at'=>now(), 'updated_at'=>now(),
            ]);
        }, 3);
        return to_route('owner.blocked.index', ['house'=>$house->id,'month'=>substr($start,0,7)])
            ->with('availability_status', 'Dates blocked. Available again on '.$end.'.');
    }

    public function destroy(House $house, int $block)
    {
        Gate::authorize('manage-house', $house);
        $start = DB::transaction(function () use ($house,$block) {
            $home = $this->lockHome($house);
            $query = DB::table('blocked_dates')->where('house_id',$home->id)
                ->where('id',$block)->where('end_date','>',$this->today());
            $row = (clone $query)->lockForUpdate()->first();
            abort_unless($row,404);
            // Keep a record of past nights if the block has already started.
            if ($row->start_date < $this->today()) {
                $query->update(['end_date'=>$this->today(),'updated_at'=>now()]);
            } else {
                $query->delete();
            }
            return $row->start_date;
        }, 3);
        return to_route('owner.blocked.index', ['house'=>$house->id,'month'=>substr($start,0,7)])
            ->with('availability_status','Block removed. Existing bookings are unchanged.');
    }
}
