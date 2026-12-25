<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;


class AdminAmenityController extends Controller
{
    private function pivot(): string
    {
        return DB::connection()->getSchemaBuilder()->hasTable('amenity_house') ? 'amenity_house' : 'amenity_houses';
    }

    private const ICONS = [
        'check'=>['General','M4 12l5 5L20 6'],
        'wifi'=>['Wi-Fi','M2 8q10-9 20 0M5 12q7-6 14 0M8 16q4-4 8 0M12 20h.1'],
        'snow'=>['AC','M12 2v20M3 7l18 10M3 17L21 7M9 4l3 3 3-3M9 20l3-3 3 3M3 10l4-1-1-4M18 19l-1-4 4-1M3 14l4 1-1 4M18 5l-1 4 4 1'],
        'kitchen'=>['Kitchen','M4 10h16v9H4zM2 12h2m16 0h2M3 8h18M7 8q5-8 10 0M12 4V2'],
        'tv'=>['TV','M2 4h20v13H2zM8 21h8M12 17v4'],
        'balcony'=>['Balcony','M2 6h20M4 6v12m4-12v12m4-12v12m4-12v12m4-12v12M2 18h20v3H2z'],
        'waves'=>['Sea view','M2 9q5-5 10 0t10 0M2 15q5-5 10 0t10 0'],
        'parking'=>['Parking','M3 3h18v18H3zM10 17V7h3a3 3 0 0 1 0 6h-3'],
        'shower'=>['Shower','M3 21V6a4 4 0 0 1 8 0M6 11a5 5 0 0 1 10 0zm2 4v1m4-1v1m4-1v1m-6 4v1m4-1v1'],
        'washer'=>['Washer','M4 2h16v20H4zM4 7h16M8 4.5h1M17 14a5 5 0 1 1-10 0 5 5 0 1 1 10 0M7 14q2-2 5 0t5 0'],
        'pool'=>['Pool','M5 15V5q1-5 5-1M14 15V5q1-5 5-1M5 8h9M5 12h9M2 17q3-2 5 0t5 0t5 0t5 0M2 21q3-2 5 0t5 0t5 0t5 0'],
        'sun'=>['Heating','M17 12a5 5 0 1 1-10 0 5 5 0 1 1 10 0M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1 1m12 12 1 1M5 19l1-1M18 6l1-1'],
        'pets'=>['Pets','M6 16q6-11 12 0t-6 4q-9 3-6-4M4 10v1m5-6v1m6-1v1m5 4v1'],
        'garden'=>['Garden','M4 19 16 8M7 16Q1 5 21 3Q22 22 7 16'],
        'bed'=>['Bed','M2 20V5m0 12h20v3m0-3v-6H10v6M8 11a2 2 0 1 1-4 0 2 2 0 1 1 4 0'],
        'coffee'=>['Coffee','M3 9h14v6q0 6-7 6t-7-6zM17 10h2a3 3 0 0 1 0 6h-2M6 3v2m4-2v2m4-2v2'],
    ];


    private function admin(Request $request): int
    {
        $user = $request->user();
        abort_unless($user && $user->role === 'admin' && !$user->is_blocked, 403);
        return $user->id;
    }

    private function version(object $row): string
    {
        return hash('sha256',serialize([$row->id,$row->name,$row->icon ?? null]));
    }

    private function filters(Request $request): array
    {
        $q = $request->input('q');
        $q = is_string($q) ? mb_substr(trim($q),0,100) : '';
        $sort = $request->input('sort');
        if (!in_array($sort,['az','za','most','few'],true)) $sort = 'most';
        return ['section'=>'amenities','q'=>$q,'sort'=>$sort];
    }

    public function listing(Request $request): array
    {
        $this->admin($request);
        $params = $this->filters($request);
        ['q'=>$q,'sort'=>$sort] = $params;
        $sorts = ['az'=>'Name A–Z','za'=>'Name Z–A',
            'most'=>'Most houses','few'=>'Fewest houses'];
        $query = DB::table('amenities as n')->select('n.*')
            ->selectSub(DB::table($this->pivot())->selectRaw('count(distinct house_id)')->whereColumn('amenity_id','n.id'),'homes');
        if ($q!=='') {
            $like = '%'.strtr(mb_strtolower($q),['!'=>'!!','%'=>'!%','_'=>'!_']).'%';
            $query->whereRaw("LOWER(n.name) LIKE ? ESCAPE '!'",[$like]);
        }
        if (in_array($sort,['most','few'],true)) $query->orderBy('homes',$sort==='most'?'desc':'asc');
        $query->orderByRaw('LOWER(n.name) '.($sort==='za'?'DESC':'ASC'))->orderBy('n.id');
        $page = max(1,min(100000,$request->integer('page',1)));
        $rows = (clone $query)->paginate(6,['*'],'page',$page);
        if ($page>$rows->lastPage()) $rows=$query->paginate(6,['*'],'page',$rows->lastPage());
        $rows->appends($params)->fragment('am-work');
        $icons = self::ICONS;
        foreach ($rows as $row) {
            $key = strtolower(preg_replace('/[^a-z0-9]/i','',$row->name));
            $row->symbol = isset($icons[$row->icon ?? '']) ? $row->icon : match ($key) {
                'airconditioning','ac'=>'snow', 'tv','television'=>'tv','seaview','beach','oceanview'=>'waves',
                'hotwater','shower'=>'shower','swimmingpool','pool'=>'pool','washingmachine','washer'=>'washer',
                'freeparking','parking'=>'parking','petsallowed','petfriendly'=>'pets','heating'=>'sun',
                default=>isset($icons[$key])?$key:'check',
            };
        }
        $chosen = $rows->getCollection()->firstWhere('id',$request->integer('item')) ?? $rows->first();
        $version = $chosen ? $this->version($chosen) : '';
        return compact('rows','chosen','params','q','sort','sorts','version','icons');
    }

    private function authorizeWrite(int $id): void
    {
        $actor = DB::table('users')->where('id',$id)->lockForUpdate()->first();
        abort_unless($actor && $actor->role==='admin' && !$actor->is_blocked,403);
    }

    private function current(int $id, string $version): object
    {
        $row = DB::table('amenities')->where('id',$id)->lockForUpdate()->first();
        if (!$row || !hash_equals($this->version($row),$version)) {
            throw ValidationException::withMessages(['stale'=>'This amenity changed. Reload and review it before trying again.']);
        }
        return $row;
    }

    public function store(Request $request)
    {
        return $this->save($request,null);
    }

    public function update(Request $request, int $amenity)
    {
        return $this->save($request,$amenity);
    }

    private function save(Request $request, ?int $id)
    {
        $admin = $this->admin($request);
        if (is_string($request->input('name'))) {
            $request->merge(['name'=>preg_replace('/\s+/u',' ',trim($request->input('name')))]);
        }
        $input = $request->validate([
            'name'=>['required','string','max:80'],
            'icon'=>['required','string',Rule::in(array_keys(self::ICONS))],
            'version'=>[$id?'required':'nullable','string','size:64'],
        ]);
        $values = ['name'=>$input['name'],'icon'=>$input['icon']];
        $schema = DB::connection()->getSchemaBuilder();
        if (!$schema->hasColumn('amenities','icon')) {
            throw ValidationException::withMessages(['icon'=>'Add the amenities.icon column before saving.']);
        }
        if ($schema->hasColumn('amenities','updated_at')) $values['updated_at']=now();
        if (!$id && $schema->hasColumn('amenities','created_at')) $values['created_at']=now();
        $saved = DB::transaction(function () use ($admin,$values,$id,$input) {
            $this->authorizeWrite($admin);
            if ($id) $this->current($id,$input['version']);
            $same = DB::table('amenities')->whereRaw('LOWER(TRIM(name)) = LOWER(?)',[$values['name']]);
            if ($id) $same->where('id','<>',$id);
            if ($same->exists()) throw ValidationException::withMessages(['name'=>'This amenity already exists.']);
            if (!$id) return DB::table('amenities')->insertGetId($values);
            DB::table('amenities')->where('id',$id)->update($values);
            return $id;
        },3);
        return to_route('admin.dashboard',['section'=>'amenities','item'=>$saved,'q'=>$values['name'],'sort'=>'az'])
            ->with('amenity_notice',$id?'Amenity updated.':'Amenity added.');
    }

    public function destroy(Request $request, int $amenity)
    {
        $admin = $this->admin($request);
        $data = $request->validate(['version'=>['required','string','size:64'],'confirm'=>['accepted']]);
        DB::transaction(function () use ($admin,$amenity,$data) {
            $this->authorizeWrite($admin);
            $this->current($amenity,$data['version']);
            $removed = DB::table('amenities')->where('id',$amenity)
                ->whereNotExists(fn($q)=>$q->selectRaw('1')->from($this->pivot())->where('amenity_id',$amenity))
                ->delete();
            if (!$removed) throw ValidationException::withMessages(['linked'=>'Unlink all houses before deleting this amenity.']);

        },3);

        return to_route('admin.dashboard',$this->filters($request)+['page'=>max(1,$request->integer('page',1))])
            ->with('amenity_notice','Amenity deleted.');
    }
}
