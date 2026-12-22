<?php

namespace App\Http\Controllers;

use App\Models\House;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClientFavoriteController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'type'=>['nullable','string','max:255'],
            'sort'=>['nullable','in:low,high,rating'],
            'page'=>['nullable','integer','min:1'],
        ]);
        $sort = $filters['sort'] ?? 'low';
        $type = $filters['type'] ?? '';
        $base = DB::table('house_user as f')
            ->join('houses as h','h.id','=','f.house_id')
            ->where('f.user_id',$request->user()->id)
            ->where('h.is_published',true)->where('h.is_approved',true);

        $types = (clone $base)->selectRaw('lower(trim(h.type)) as kind, count(*) as qty')
            ->groupByRaw('lower(trim(h.type))')->orderBy('kind')->pluck('qty','kind')->all();
        $total = array_sum($types);
        if ($type !== '') {
            $base->whereRaw('lower(trim(h.type)) = ?',[$type]);
        }
        $scores = DB::table('reviews as r')
            ->join('house_bookings as b','b.id','=','r.house_booking_id')
            ->whereColumn('r.user_id','b.user_id')->whereBetween('r.rating',[1,5])
            ->selectRaw('b.house_id, AVG(r.rating) as score')->groupBy('b.house_id');

        $query = $base->leftJoin('neighborhoods as n','n.id','=','h.neighborhood_id')
            ->leftJoinSub($scores,'ratings','ratings.house_id','=','h.id')
            ->select('h.id','h.title','h.price_per_night','h.type','h.beds','h.bathrooms',
                'h.max_guests','n.name as area','ratings.score')
            ->selectSub(DB::table('house_photos as p')->select('p.path')
                ->whereColumn('p.house_id','h.id')->whereNotNull('p.path')->where('p.path','!=','')
                ->orderByRaw("CASE WHEN p.path = 'houses/default.jpg' THEN 1 ELSE 0 END")
                ->orderBy('p.position')->orderBy('p.id')->limit(1), 'cover');

        if ($sort === 'rating') {
            $query->orderByRaw('COALESCE(ratings.score, 0) DESC');
        }
        $houses = $query->orderBy('h.price_per_night',$sort === 'high' ? 'desc' : 'asc')
            ->orderBy('h.id')->paginate(9, ['*'], 'page', (int) ($filters['page'] ?? 1))->withQueryString();
        if ($houses->currentPage() > $houses->lastPage()) {
            return to_route('favorites.index',['type'=>$type,'sort'=>$sort,'page'=>$houses->lastPage()]);
        }
        return response()->view('client.favorites', compact('houses','total','types','type','sort'))
            ->header('Cache-Control','private, no-store');
    }

    public function update(Request $request, House $house)
    {
        $request->validate(['saved'=>['required','boolean']]);
        $saved = $request->boolean('saved');
        $key = ['user_id'=>$request->user()->id, 'house_id'=>$house->id];
        if ($saved) {
            abort_unless($house->is_published && $house->is_approved,404);
            DB::table('house_user')->insertOrIgnore($key);
        } else {
            DB::table('house_user')->where($key)->delete();
        }

        if ($request->expectsJson()) {
            return response()->json(['id'=>$house->id,'saved'=>$saved]);
        }
        return back()->with('favorite_notice', $saved ? 'Home saved.' : 'Home removed from favorites.');
    }
}
