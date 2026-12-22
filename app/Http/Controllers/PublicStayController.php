<?php

namespace App\Http\Controllers;

use App\Models\{House, StayPrice};
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PublicStayController extends Controller
{
    private function visible(House $house): void
    {
        abort_unless($house->is_approved && $house->is_published, 404);
    }

    private function earliest(): string
    {
        return now('Africa/Casablanca')->addDay()->toDateString();
    }

    public function show(Request $request, House $house)
    {
        $this->visible($house);
        $house->load(['photos','neighborhood','amenities','user']);
        $viewer = $request->user();
        $client = $viewer && $viewer->role === 'client' && !$viewer->is_blocked && $viewer->id != $house->user_id;
        $saved = $client && DB::table('house_user')->where(['user_id'=>$viewer->id,'house_id'=>$house->id])->exists();
        $guest = !$viewer;
        $base = DB::table('reviews as r')->join('house_bookings as b','b.id','=','r.house_booking_id')
            ->join('users as u','u.id','=','r.user_id')->where('b.house_id',$house->id)
            ->whereColumn('b.user_id','r.user_id')->whereBetween('r.rating',[1,5]);
        $summary = (clone $base)->selectRaw('count(*) as quantity, avg(r.rating) as score')->first();
        $reviews = $base->select('r.*','u.name as author')->orderByDesc('r.id')->simplePaginate(6)->withQueryString()->fragment('stay-reviews');
        $earliest = $this->earliest();
        $initial = [];
        foreach (['start_date','end_date','guests'] as $key) {
            $v = old($key, $request->query($key));
            $initial[$key] = is_scalar($v) ? (string) $v : '';
        }
        return view('pages.public-stay', compact('house','client','guest','saved','reviews','summary','earliest','initial'));
    }

    private function dates(Request $request, House $house): array
    {
        $this->visible($house);
        return $request->validate([
            'start_date'=>['required','date_format:Y-m-d','after_or_equal:'.$this->earliest()],
            'end_date'=>['required','date_format:Y-m-d','after:start_date'],
            'guests'=>['required','integer','min:1','max:'.$house->max_guests],
        ]);
    }

    private function calculate(House $house, array $dates): array
    {
        $start = $dates['start_date'];
        $end = $dates['end_date'];
        try {
            $price = StayPrice::calculate($house, $start, $end);
        } catch (DomainException $e) {
            throw ValidationException::withMessages(['end_date'=>$e->getMessage()]);
        }
        $overlap = fn ($table) => DB::table($table)->where('house_id',$house->id)
            ->where('start_date','<',$end)->where('end_date','>',$start);
        $busy = $overlap('house_bookings')->where(function ($q) {
            $q->where('status','confirmed')->orWhere(fn ($pending) => $pending
                ->where('status','pending')->where('created_at','>',now()->subHours(48)));
        });
        if ($overlap('blocked_dates')->exists() || $busy->exists()) {
            throw ValidationException::withMessages(['start_date'=>'These dates are unavailable. Choose another stay.']);
        }
        return $price;
    }

    public function quote(Request $request, House $house)
    {
        $price = $this->calculate($house, $this->dates($request,$house));
        return response()->json($price)->header('Cache-Control','private, no-store');
    }

    public function book(Request $request, House $house)
    {
        abort_if($request->user()->id == $house->user_id,403);
        $request->validate(['quoted_total'=>['required','numeric'],'message'=>['nullable','string','max:1000']]);
        $id = DB::transaction(function () use ($request,$house) {
            // Acquire the SQLite write lock before reading availability.
            if (DB::connection()->getDriverName() === 'sqlite') {
                DB::table('houses')->where('id',$house->id)->update(['id'=>DB::raw('id')]);
            }
            $fresh = House::lockForUpdate()->findOrFail($house->id);
            abort_if($request->user()->id == $fresh->user_id,403);
            $dates = $this->dates($request,$fresh);
            $amounts = $this->calculate($fresh,$dates)['amounts'];
            if ((string)$request->input('quoted_total') !== $amounts['total']) {
                throw ValidationException::withMessages(['quoted_total'=>'The price changed. Review the new total before requesting.']);
            }
            DB::table('house_bookings')->where('house_id',$fresh->id)->where('status','pending')
                ->where('created_at','<=',now()->subHours(48))->update(['status'=>'refused','updated_at'=>now()]);
            return DB::table('house_bookings')->insertGetId($dates + $amounts + [
                'house_id'=>$fresh->id,'user_id'=>$request->user()->id,'message'=>$request->input('message'),
                'status'=>'pending','created_at'=>now(),'updated_at'=>now(),
            ]);
        }, 3);
        return to_route('houses.show',$house)->with('stay_success',"Request #$id sent. The host has 48 hours to respond. No payment was taken.");
    }

    public function favorite(Request $request, House $house)
    {
        $this->visible($house);
        $request->validate(['saved'=>['required','boolean']]);
        $keys = ['user_id'=>$request->user()->id, 'house_id'=>$house->id];
        if ($request->boolean('saved')) {
            DB::table('house_user')->insertOrIgnore($keys);
        } else {
            DB::table('house_user')->where($keys)->delete();
        }
        return back();
    }
}
