<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminUserController extends Controller
{
    private function admin(Request $request): void
    {
        $actor = $request->user();
        abort_unless($actor && $actor->role === 'admin' && !$actor->is_blocked, 403);
    }

    public function presence(Request $request)
    {
        $this->admin($request);
        $data = $request->validate([
            'ids' => ['required', 'array', 'max:10'],
            'ids.*' => ['integer', 'min:1', 'distinct'],
        ]);
        $ids = $data['ids'];
        $last = \Illuminate\Support\Facades\Cache::many(
            array_map(fn ($id) => "presence:$id", $ids)
        );
        $sessions = DB::connection(config('session.connection'))->table(config('session.table'))
            ->whereIn('user_id', $ids)->where('last_activity', '>', now()->subMinutes(5)->timestamp)
            ->pluck('user_id')->flip();
        $blocked = DB::table('users')->whereIn('id', $ids)->where('is_blocked', true)->pluck('id')->flip();
        $result = [];
        foreach ($ids as $id) {
            $seen = $last["presence:$id"] ?? null;
            $result[$id] = [
                'online' => $sessions->has($id) && !$blocked->has($id) && $seen > now()->subMinutes(5)->timestamp,
                'last' => $seen,
            ];
        }

        return response()->json($result)->header('Cache-Control', 'private, no-store');
    }

    public function listing(Request $request): array
    {
        $this->admin($request);
        $q = $request->query('q');
        $search = is_string($q) ? mb_substr(trim($q), 0, 100) : '';
        $role = $request->query('role');
        $status = $request->query('status');
        $role = in_array($role,['client','owner','admin'],true) ? $role : '';
        $status = in_array($status,['active','blocked'],true) ? $status : '';
        $filters = array_filter(['section'=>'users','q'=>$search,'role'=>$role,'status'=>$status],
            fn($value) => $value !== '');

        $totals = DB::table('users')->selectRaw("COUNT(*) AS accounts,
            COUNT(CASE WHEN role='client' THEN 1 END) AS clients,
            COUNT(CASE WHEN role='owner' THEN 1 END) AS owners,
            COUNT(CASE WHEN is_blocked THEN 1 END) AS blocked")->first();

        $query = DB::table('users')->select('id','name','photo','email','phone','country',
            'created_at','role','is_blocked','is_approved');
        if ($search !== '') {
            $pattern = '%'.strtr(mb_strtolower($search), ['!'=>'!!','%'=>'!%','_'=>'!_']).'%';
            $query->whereRaw("(LOWER(name) LIKE ? ESCAPE '!' OR LOWER(email) LIKE ? ESCAPE '!')", [$pattern,$pattern]);
        }
        if ($role) {
            $query->where('role',$role);
        }
        if ($status) {
            $query->where('is_blocked',$status === 'blocked');
        }
        $page = max(1, min(10000000, $request->integer('page',1)));
        $rows = $query->orderByDesc('id')->paginate(5,['*'],'page',$page)->appends($filters);
        if ($page > $rows->lastPage()) {
            $rows = $query->paginate(5,['*'],'page',$rows->lastPage())->appends($filters);
        }
        $selected = $rows->getCollection()->firstWhere('id',$request->integer('selected')) ?? $rows->first();

        return compact('rows','selected','totals','search','role','status','filters');
    }

    public function update(Request $request, int $account)
    {
        $this->admin($request);
        $data = $request->validate([
            'blocked'=>['required','boolean'],
            'confirm'=>['accepted'],
        ]);
        $blocked = (bool)$data['blocked'];
        $actorId = (int)$request->user()->id;
        abort_if($actorId === $account,403);

        DB::transaction(function () use ($account,$blocked,$actorId) {
            $actor = DB::table('users')->where('id',$actorId)->lockForUpdate()->first();
            abort_unless($actor && $actor->role === 'admin' && !$actor->is_blocked,403);
            $target = DB::table('users')->where('id',$account)->lockForUpdate()->first();
            abort_unless($target,404);
            abort_unless(in_array($target->role,['owner','client'],true),403);
            if ((bool)$target->is_blocked === $blocked) {
                return;
            }
            $changes = ['is_blocked'=>$blocked,'updated_at'=>now()];
            if ($blocked) {
                $changes['remember_token'] = null;
            }
            DB::table('users')->where('id',$account)->where('role',$target->role)->update($changes);
        }, 3);

        return back()->with('access_notice', $blocked ? 'Account blocked.' : 'Account unblocked.');
    }
}
