<?php

namespace App\Http\Controllers;

use App\Services\BookingClock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminBookingController extends Controller
{
    private function admin(Request $request): int
    {
        $actor = $request->user();
        abort_unless($actor && $actor->role === 'admin' && !$actor->is_blocked, 403);
        return $actor->id;
    }

    private function allowed(object $b): bool
    {
        return in_array($b->status, ['pending','confirmed'], true)
            && substr($b->start_date,0,10) > now('Africa/Casablanca')->toDateString()
            && ($b->status !== 'pending' || ($b->created_at && $b->created_at > now()->subHours(48)->toDateTimeString()));
    }

    private function version(object $b): string
    {
        return hash('sha256', serialize([$b->id,$b->house_id,$b->user_id,$b->start_date,$b->end_date,
            $b->guests,$b->total,$b->deposit,$b->deposit_paid_at,$b->status,$b->updated_at]));
    }

    private function date($value): string
    {
        if (!is_string($value) || !preg_match('/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/D',$value,$parts)) return '';
        return checkdate((int)$parts[2],(int)$parts[3],(int)$parts[1]) ? $value : '';
    }

    public function listing(Request $request): array
    {
        $this->admin($request);
        BookingClock::sync();
        $states = ['all'=>'All statuses','pending'=>'Pending','confirmed'=>'Confirmed',
            'completed'=>'Completed','refused'=>'Refused','cancelled'=>'Cancelled'];
        $status = $request->query('filter');
        if (!is_string($status) || !isset($states[$status])) $status='all';
        $q = $request->query('q');
        $q = is_string($q) ? mb_substr(trim($q),0,100) : '';
        $from = $this->date($request->query('from'));
        $until = $this->date($request->query('until'));
        $dateError = $from && $until && $from > $until;
        $params = array_filter(['section'=>'bookings','filter'=>$status,'q'=>$q,'from'=>$from,'until'=>$until],
            fn($v)=>$v!=='');
        $counts = DB::table('house_bookings')->selectRaw('status, count(*) as qty')
            ->groupBy('status')->pluck('qty','status')->all();
        $counts['all'] = array_sum($counts);
        $query = DB::table('house_bookings as b')
            ->leftJoin('houses as h','h.id','=','b.house_id')
            ->leftJoin('users as g','g.id','=','b.user_id')
            ->leftJoin('users as o','o.id','=','h.user_id')
            ->leftJoin('neighborhoods as n','n.id','=','h.neighborhood_id')
            ->select('b.*','h.title','n.name as area','g.name as guest','o.name as host',
                'g.photo as guest_photo','o.photo as host_photo')
            ->selectSub(DB::table('house_photos as p')->select('path')->whereColumn('p.house_id','b.house_id')
                ->orderByRaw("CASE WHEN p.path='houses/default.jpg' THEN 1 ELSE 0 END")
                ->orderBy('p.position')->orderBy('p.id')->limit(1),'cover');
        if ($status!=='all') $query->where('b.status',$status);
        if ($dateError) $query->whereRaw('1=0');
        // Match occupied nights. A checkout date is not a booked night.
        if ($from) $query->whereDate('b.end_date','>',$from);
        if ($until) $query->whereDate('b.start_date','<=',$until);
        if ($q!=='') {
            $like = '%'.strtr(mb_strtolower($q),['!'=>'!!','%'=>'!%','_'=>'!_']).'%';
            $query->where(function($sub) use ($like,$q) {
                foreach (['h.title','g.name','o.name'] as $column) {
                    $sub->orWhereRaw("LOWER($column) LIKE ? ESCAPE '!'",[$like]);
                }
                if (preg_match('/^#?(?:DR-)?([0-9]{1,15})$/iD',$q,$m)) $sub->orWhere('b.id',(int)$m[1]);
            });
        }
        $page = min(100000,max(1,$request->integer('page',1)));
        $rows = $query->orderByDesc('b.created_at')->orderByDesc('b.id')
            ->paginate(5,['*'],'page',$page)->appends($params)->fragment('ab-work');
        $chosen = $rows->getCollection()->firstWhere('id',$request->integer('booking')) ?? $rows->first();
        $canCancel = $chosen && $this->allowed($chosen);
        $version = $canCancel ? $this->version($chosen) : '';
        return compact('states','status','counts','q','from','until','dateError','params','rows','chosen','canCancel','version');
    }

    public function cancel(Request $request, int $booking)
    {
        $admin = $this->admin($request);
        if (is_string($request->input('reason'))) $request->merge(['reason'=>trim($request->input('reason'))]);
        $data = $request->validate([
            'reason'=>['required','string','max:600'],
            'version'=>['required','string','size:64'],
            'confirm'=>['accepted'],
        ]);
        DB::transaction(function () use ($admin,$booking,$data) {
            $target = DB::table('house_bookings')->where('id',$booking);
            if (DB::connection()->getDriverName()==='sqlite') {
                (clone $target)->update(['id'=>DB::raw('id')]);
            }
            $actor = DB::table('users')->where('id',$admin)->lockForUpdate()->first();
            abort_unless($actor && $actor->role==='admin' && !$actor->is_blocked,403);
            $b = (clone $target)->lockForUpdate()->first();
            abort_unless($b,404);
            if (!$this->allowed($b) || !hash_equals($this->version($b),$data['version'])) {
                throw ValidationException::withMessages(['booking'=>'Booking changed or is no longer eligible. Review it again.']);
            }
            $now = now();
            $changed = $target->where('status',$b->status)->update([
                'status'=>'cancelled','admin_cancel_reason'=>$data['reason'],
                'admin_cancelled_by'=>$admin,'admin_cancelled_at'=>$now,'updated_at'=>$now,
            ]);
            abort_unless($changed===1,409);
        },3);
        return to_route('admin.dashboard',['section'=>'bookings','filter'=>'cancelled','q'=>'#DR-'.$booking])
            ->with('booking_notice','Booking #DR-'.str_pad((string)$booking,4,'0',STR_PAD_LEFT).' cancelled.');
    }
}
