<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminReviewController extends Controller
{
    private function admin(Request $request): int
    {
        $actor = $request->user();
        abort_unless($actor && $actor->role === 'admin' && !$actor->is_blocked, 403);
        return $actor->id;
    }

    private function replyColumn(): string
    {
        $schema = DB::connection()->getSchemaBuilder();
        foreach (['reply', 'replay'] as $column) {
            if ($schema->hasColumn('reviews', $column)) return $column;
        }
        throw new \LogicException('Expected a reply or replay column on reviews.');
    }

    private function version(object $row): string
    {
        return hash('sha256', serialize([$row->id, $row->user_id, $row->house_booking_id,
            $row->rating, $row->comment, $row->host_reply, $row->updated_at]));
    }

    private function filters(Request $request): array
    {
        $q = $request->input('q');
        $q = is_string($q) ? mb_substr(trim($q), 0, 100) : '';
        $rating = $request->integer('rating');
        if ($rating < 1 || $rating > 5) $rating = 0;
        $reply = $request->input('reply');
        if (!in_array($reply,['yes','no'],true)) $reply = 'all';
        return ['section'=>'reviews','q'=>$q,'rating'=>$rating,'reply'=>$reply];
    }

    public function listing(Request $request): array
    {
        $this->admin($request);
        $column = $this->replyColumn();
        $params = $this->filters($request);
        ['q'=>$q,'rating'=>$rating,'reply'=>$reply] = $params;
        $hasReply = "NULLIF(TRIM(r.$column), '') IS NOT NULL";
        $metrics = DB::table('reviews as r')
            ->selectRaw("COUNT(*) as amount, AVG(r.rating) as average,
                COUNT(CASE WHEN $hasReply THEN 1 END) as answered")->first();

        $query = DB::table('reviews as r')
            ->leftJoin('house_bookings as b','b.id','=','r.house_booking_id')
            ->leftJoin('houses as h','h.id','=','b.house_id')
            ->leftJoin('neighborhoods as n','n.id','=','h.neighborhood_id')
            ->leftJoin('users as g','g.id','=','r.user_id')
            ->leftJoin('users as o','o.id','=','h.user_id')
            ->select('r.id','r.user_id','r.house_booking_id','r.rating','r.comment',
                'r.created_at','r.updated_at',"r.$column as host_reply",
                'h.id as home_id','h.title','n.name as area','g.name as guest',
                'g.photo as guest_photo','o.name as host','o.photo as host_photo')
            ->selectSub(DB::table('house_photos as p')->select('p.path')
                ->whereColumn('p.house_id','h.id')->where('p.path','<>','')
                ->orderByRaw("CASE WHEN p.path='houses/default.jpg' THEN 1 ELSE 0 END")
                ->orderBy('p.position')->orderBy('p.id')->limit(1),'cover');
        if ($rating) $query->where('r.rating',$rating);
        if ($reply!=='all') $query->whereRaw($reply==='yes' ? $hasReply : "NOT ($hasReply)");
        if ($q!=='') {
            $like = '%'.strtr(mb_strtolower($q),['!'=>'!!','%'=>'!%','_'=>'!_']).'%';
            $query->where(function ($sub) use ($like) {
                foreach (['g.name','h.title','o.name'] as $field) {
                    $sub->orWhereRaw("LOWER($field) LIKE ? ESCAPE '!'",[$like]);
                }
            });
        }
        $page = max(1,min(100000,$request->integer('page',1)));
        $query->orderByDesc('r.created_at')->orderByDesc('r.id');
        $rows = (clone $query)->paginate(5,['*'],'page',$page);
        if ($page > $rows->lastPage()) {
            $rows = $query->paginate(5,['*'],'page',$rows->lastPage());
        }
        $rows->appends($params)->fragment('ar-work');
        $chosen = $rows->getCollection()->firstWhere('id',$request->integer('review')) ?? $rows->first();
        $version = $chosen ? $this->version($chosen) : '';
        return compact('params','q','rating','reply','metrics','rows','chosen','version');
    }

    public function destroy(Request $request, int $review)
    {
        $id = $this->admin($request);
        $data = $request->validate([
            'version'=>['required','string','size:64'],
            'confirm'=>['accepted'],
        ]);
        $column = $this->replyColumn();
        DB::transaction(function () use ($id,$review,$data,$column) {
            $actor = DB::table('users')->where('id',$id)->lockForUpdate()->first();
            abort_unless($actor && $actor->role==='admin' && !$actor->is_blocked,403);
            $current = DB::table('reviews')->where('id',$review)->lockForUpdate()
                ->first(['*',"$column as host_reply"]);
            if (!$current || !hash_equals($this->version($current),$data['version'])) {
                throw ValidationException::withMessages(['review'=>'This review changed or was removed. Check the current version.']);
            }
            $deleted = DB::table('reviews')->where('id',$review)
                ->where('updated_at',$current->updated_at)->where($column,$current->host_reply)
                ->where('comment',$current->comment)->where('rating',$current->rating)->delete();
            abort_unless($deleted===1,409);
        },3);

        return to_route('admin.dashboard',$this->filters($request)+['page'=>max(1,$request->integer('page',1))])
            ->with('review_notice','Review removed. The booking is unchanged.');
    }
}
