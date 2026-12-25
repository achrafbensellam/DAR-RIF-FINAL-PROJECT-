<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminHouseController extends Controller
{
    private function admin(Request $request): int
    {
        $user = $request->user();
        abort_unless($user && $user->role === 'admin' && !$user->is_blocked, 403);
        return $user->id;
    }

    private function state(object $h): string
    {
        return !$h->is_published ? 'draft' : ($h->is_approved ? 'live' : 'pending');
    }

    // Include related rows so changes to a gallery or amenities invalidate old forms.
    private function snapshot(int $id, bool $lock = false): array
    {
        $query = DB::table('houses')->where('id',$id);
        $home = ($lock ? $query->lockForUpdate() : $query)->first();
        abort_unless($home,404);
        $photos = DB::table('house_photos')->where('house_id',$id)
            ->orderBy('position')->orderBy('id')->get(['id','path','position']);
        $features = DB::table('amenity_house as ah')->join('amenities as a','a.id','=','ah.amenity_id')
            ->where('ah.house_id',$id)->orderBy('a.id')->get(['a.id','a.name']);
        $version = hash('sha256',serialize([$home,$photos->all(),$features->all()]));
        return compact('home','photos','features','version');
    }

    public function listing(Request $request): array
    {
        $this->admin($request);
        $labels = ['all'=>'Total houses','live'=>'Published','pending'=>'In review','draft'=>'Drafts'];
        $status = $request->query('filter');
        if (!is_string($status) || !isset($labels[$status])) $status = 'all';
        $areas = DB::table('neighborhoods')->orderBy('name')->pluck('name','id');
        $area = $request->integer('area');
        if (!$areas->has($area)) $area = 0;
        $q = $request->query('q');
        $q = is_string($q) ? mb_substr(trim($q),0,100) : '';
        $params = array_filter(['section'=>'houses','filter'=>$status,'area'=>$area,'q'=>$q],
            fn($v)=>$v!==0 && $v!=='');
        $counts = [
            'all'=>DB::table('houses')->count(),
            'live'=>DB::table('houses')->where('is_published',true)->where('is_approved',true)->count(),
            'pending'=>DB::table('houses')->where('is_published',true)->where('is_approved',false)->count(),
            'draft'=>DB::table('houses')->where('is_published',false)->count(),
        ];
        $query = DB::table('houses as h')->join('users as u','u.id','=','h.user_id')
            ->leftJoin('neighborhoods as n','n.id','=','h.neighborhood_id')
            ->select('h.id','h.title','h.is_published','h.is_approved','u.name','u.photo','u.role',
                'u.is_blocked','u.is_approved as verified','n.name as area')
            ->selectSub(DB::table('house_photos')->select('path')->whereColumn('house_id','h.id')
                ->orderBy('position')->orderBy('id')->limit(1),'cover');
        if ($status==='draft') $query->where('h.is_published',false);
        if (in_array($status,['live','pending'],true)) {
            $query->where('h.is_published',true)->where('h.is_approved',$status==='live');
        }
        if ($area) $query->where('h.neighborhood_id',$area);
        if ($q!=='') {
            $like = '%'.strtr(mb_strtolower($q),['!'=>'!!','%'=>'!%','_'=>'!_']).'%';
            $query->whereRaw("(LOWER(h.title) LIKE ? ESCAPE '!' OR LOWER(u.name) LIKE ? ESCAPE '!')",[$like,$like]);
        }
        $page = max(1,min(100000,$request->integer('page',1)));
        $homes = $query->orderBy('h.id')->paginate(5,['*'],'page',$page)->appends($params)->fragment('ah-work');
        foreach ($homes as $item) $item->state = $this->state($item);
        $chosen = $homes->getCollection()->firstWhere('id',$request->integer('house')) ?? $homes->first();
        $details = $chosen ? $this->snapshot($chosen->id) : [];
        return compact('labels','counts','areas','area','q','status','params','homes','chosen') + $details;
    }

    public function moderate(Request $request, int $house)
    {
        $admin = $this->admin($request);
        $input = $request->validate([
            'decision'=>['required','string','in:approve,reject,unpublish'],
            'reason'=>['required_unless:decision,approve','nullable','string','max:600'],
            'version'=>['required','string','size:64'],
            'confirm'=>['accepted'],
        ]);
        $action = $input['decision'];
        $approve = $action==='approve';
        $reason = trim($input['reason'] ?? '');
        if (!$approve && $reason==='') throw ValidationException::withMessages(['reason'=>'Give the owner a reason.']);
        DB::transaction(function () use ($admin,$house,$action,$approve,$input,$reason) {
            $actor = DB::table('users')->where('id',$admin)->lockForUpdate()->first();
            abort_unless($actor && $actor->role==='admin' && !$actor->is_blocked,403);
            $snapshot = $this->snapshot($house,true);
            $home = $snapshot['home'];
            if (!hash_equals($snapshot['version'],$input['version']) ||
                $this->state($home)!==($action==='unpublish'?'live':'pending')) {
                throw ValidationException::withMessages(['version'=>'This listing changed. Review the latest version first.']);
            }
            if ($approve) {
                $owner = DB::table('users')->where('id',$home->user_id)->lockForUpdate()->first();
                if (!$owner || $owner->role!=='owner' || !$owner->is_approved || $owner->is_blocked) {
                    throw ValidationException::withMessages(['owner'=>'An active, approved owner is required.']);
                }
            }
            $changed = DB::table('houses')->where('id',$house)->where('is_published',true)
                ->where('is_approved',$action==='unpublish')->update([
                    'is_published'=>$approve,'is_approved'=>$approve,
                    'moderation_reason'=>$approve ? null : $reason,'updated_at'=>now(),
                ]);
            abort_unless($changed===1,409);
        },3);
        return to_route('admin.dashboard',['section'=>'houses','filter'=>$action==='unpublish'?'live':'pending'])
            ->with('house_notice',match ($action) {
                'approve'=>'Listing approved and published.',
                'reject'=>'Listing returned to the owner as a draft.',
                'unpublish'=>'Listing unpublished. Existing bookings are unchanged.',
            });
    }
}
