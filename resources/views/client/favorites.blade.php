@extends('layouts.main')
@section('content')
@php
    $typeNames = ['villa'=>'Villas','apartment'=>'Apartments','house'=>'Houses','studio'=>'Studios','riad'=>'Riads','room'=>'Rooms'];
    $sorts = ['low'=>'Price: low to high','high'=>'Price: high to low','rating'=>'Highest rated'];
    $cash = fn($v) => rtrim(rtrim(number_format($v,2,'.',','),'0'),'.');
    $features = [
        ['max_guests','guest','M2 21v-2q0-5 7-5t7 5v2M9 10a4 4 0 1 0 0-8 4 4 0 1 0 0 8M17 3a4 4 0 0 1 0 7M18 14q4 1 4 6'],
        ['beds','bed','M2 5v15 M22 20v-8a3 3 0 0 0-3-3h-7v7 M2 16h20 M7 9a2 2 0 1 0 0 4 2 2 0 1 0 0-4'],
        ['bathrooms','bath','M2 12h20 M3 12v2a5 5 0 0 0 5 5h8a5 5 0 0 0 5-5v-2 M5 12V5a3 3 0 0 1 6 0 M9 6h4 M7 19l-1 2 M17 19l1 2'],
    ];
@endphp
<style>
#dr-favorites{width:min(92%,1280px);margin:0 auto;padding:clamp(24px,3vw,48px) 0 100px;color:#072237;overflow-wrap:anywhere}
#dr-favorites *{box-sizing:border-box}
#dr-favorites [hidden]{display:none!important}
#dr-favorites :is(a,button,select):focus-visible{outline:3px solid #087d9b;outline-offset:3px}
#dr-favorites .fv-row{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
#dr-favorites h1{font-size:clamp(31px,4vw,48px);font-weight:800;letter-spacing:-.05em;line-height:1.18}
#dr-favorites .fv-action{display:inline-flex;align-items:center;justify-content:center;min-height:46px;gap:9px;padding:10px 18px;border-radius:14px;border:1px solid #072237;font-size:15px;font-weight:800;background:white}
#dr-favorites .fv-action:hover{background:#eafaff}
#dr-favorites .fv-primary{background:#25cdf7;border-color:#25cdf7;font-size:14px}
#dr-favorites .fv-primary:hover{background:#63ddfb}
#dr-favorites .fv-types{display:flex;align-items:center;flex-wrap:wrap;gap:4px;padding:3px;border:1px solid #d4dfe8;border-radius:19px;max-width:100%;background:white}
#dr-favorites .fv-types a{display:flex;align-items:center;justify-content:center;min-height:44px;padding:8px 20px;border-radius:16px;font-size:14px;font-weight:800}
#dr-favorites .fv-types a:hover{background:#e8faff}
#dr-favorites .fv-types a[aria-current]{background:#072237;color:white}
#dr-favorites .fv-select{position:relative;display:flex;align-items:center;max-width:100%}
#dr-favorites .fv-select svg{position:absolute;left:14px;pointer-events:none}
#dr-favorites select{width:100%;min-height:48px;font-weight:700;font-size:15px;color:#072237;border:1px solid #ccd7e2;border-radius:14px;background-color:#fff;padding:10px 38px 10px 44px}
#dr-favorites .fv-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:clamp(18px,1.7vw,27px)}
#dr-favorites .fv-card{min-width:0;background:white;border-radius:22px;box-shadow:0 6px 20px #07223708;border:1px solid #dce5ec;display:flex;flex-direction:column}
#dr-favorites .fv-media{position:relative;aspect-ratio:4/3}
#dr-favorites .fv-image{display:block;position:absolute;inset:0;border-radius:21px;overflow:hidden;background:#deedf3}
#dr-favorites .fv-image img{height:100%;width:100%;object-fit:cover}
#dr-favorites .fv-content{display:flex;flex-direction:column;flex:1;padding:18px}
#dr-favorites .fv-content h2{font-size:clamp(20px,1.75vw,25px);font-weight:800;letter-spacing:-.035em;line-height:1.25}
#dr-favorites .fv-facts{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px 5px;margin:20px 0;font-size:14px;color:#354960;font-weight:600}
#dr-favorites .fv-facts li{display:flex;align-items:center;gap:6px}
#dr-favorites .fv-bottom{margin-top:auto;border-top:1px solid #dce5ec;padding-top:15px}
#dr-favorites .fv-empty{padding:64px 20px;border:1px dashed #bbcbd6;border-radius:20px;text-align:center}
@media(max-width:1100px){#dr-favorites .fv-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:760px){
 #dr-favorites .fv-content{padding:14px}
 #dr-favorites .fv-types a{padding:8px 12px}
 #dr-favorites .fv-facts{font-size:13px}
 #dr-favorites .fv-select,#dr-favorites .fv-sort{flex:1}
 #dr-favorites select{font-size:16px}
}
@media(max-width:690px){
 #dr-favorites .fv-grid{grid-template-columns:1fr}
 #dr-favorites .fv-sort,#dr-favorites .fv-types{width:100%;flex:auto}
 #dr-favorites .fv-types a{flex:auto;font-size:13px;padding:7px 9px}
 #dr-favorites .fv-bottom .fv-primary{flex:1;max-width:155px}
}
@media(max-width:370px){#dr-favorites .fv-bottom .fv-primary{min-width:100%}}
@media(prefers-reduced-motion:no-preference){
 #dr-favorites .fv-image img{transition:transform .38s ease}
 #dr-favorites .fv-image:hover img{transform:scale(1.04)}
}
</style>
<section id="dr-favorites" aria-labelledby="fv-heading">
    <header class="fv-row">
        <div class="flex flex-wrap items-center gap-3">
            <h1 id="fv-heading" tabindex="-1">My favorites</h1>
            <span class="rounded-xl bg-cyan-100 px-3 py-1 text-lg font-extrabold text-cyan-900" aria-label="{{ $total }} saved homes">{{ $total }}</span>
        </div>
        <a class="fv-action" href="{{ route('houses.index') }}">Explore homes <svg width="18" height="18" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" fill="none" aria-hidden="true"><path d="M5 19 19 5M6 5h13v13"/></svg></a>
    </header>
    @if(session('favorite_notice'))
        <p role="status" class="mt-4 rounded-xl bg-cyan-50 p-4">{{ session('favorite_notice') }}</p>
    @endif
    @if($total)
        <div class="fv-row my-6 sm:my-8">
            <nav class="fv-types" aria-label="Filter by property type">
                <a href="{{ route('favorites.index',['sort'=>$sort]) }}" @if($type==='') aria-current="page" @endif>All homes</a>
                @foreach($types as $key=>$number)
                    @if((string)$key !== '')
                        <a href="{{ route('favorites.index',['type'=>$key,'sort'=>$sort]) }}" @if($type===(string)$key) aria-current="page" @endif>{{ $typeNames[$key] ?? ucfirst($key) }}</a>
                    @endif
                @endforeach
            </nav>
            <form method="GET" action="{{ route('favorites.index') }}" class="fv-sort flex items-center gap-2">
                @if($type!=='')<input type="hidden" name="type" value="{{ $type }}">@endif
                <label class="fv-select">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 3v18l-3-3m3 3 3-3M12 5h10M12 12h7m-7 7h4"/></svg>
                    <select name="sort" aria-label="Sort saved homes" data-fv-sort>
                        @foreach($sorts as $key=>$title)
                            <option value="{{ $key }}" @selected($sort===$key)>{{ $title }}</option>
                        @endforeach
                    </select>
                </label>
                <button class="fv-action" type="submit" data-fv-apply>Apply</button>
            </form>
        </div>
    @endif
    @if($houses->isEmpty())
        <div class="fv-empty mt-7">
            <svg class="mx-auto mb-5 text-[#087D9B]" width="48" height="48" viewBox="0 0 24 24" fill="#e5faff" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" aria-hidden="true"><path d="M12 21.1 3.6 13A5.8 5.8 0 0 1 12 5.1 5.8 5.8 0 0 1 20.4 13Z"/></svg>
            <h2 class="text-2xl font-extrabold">{{ $total ? 'No homes match this filter' : 'Save a home for later' }}</h2>
            <p class="my-4 text-slate-600">{{ $total ? 'Try another property type.' : 'Tap the heart on a listing to find it here.' }}</p>
            <a class="fv-action fv-primary" href="{{ $total ? route('favorites.index') : route('houses.index') }}">{{ $total ? 'All favorites' : 'Explore homes' }} <svg width="18" height="18" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" fill="none" aria-hidden="true"><path d="M4 12h16M13 5l7 7-7 7"/></svg></a>
        </div>
    @else
        <div class="fv-grid">
            @foreach($houses as $house)
                @php
                    $url = route('houses.show',$house->id);
                @endphp
                <article class="fv-card" data-fv-card="{{ $house->id }}">
                    <div class="fv-media">
                        <a class="fv-image" href="{{ $url }}">
                            <img src="{{ asset($house->cover ?: 'houses/default.jpg') }}" alt="{{ $house->title }}"
                                 data-fv-fallback="{{ asset('houses/default.jpg') }}" loading="{{ $loop->index<3 ? 'eager':'lazy' }}">
                            <span class="absolute left-3 top-3 rounded-full bg-white px-3 py-2 text-sm font-bold capitalize shadow-sm">{{ $house->type }}</span>
                        </a>
                        @include('components.favorite-heart',['house'=>$house,'onFavorites'=>true])
                    </div>
                    <div class="fv-content">
                        <div class="fv-row">
                            <h2><a class="hover:underline" href="{{ $url }}">{{ $house->title }}</a></h2>
                            @if($house->score!==null)
                                <span class="inline-flex items-center gap-1 font-extrabold"><svg width="18" height="18" viewBox="0 0 24 24" fill="#f5ae08" aria-label="Rating"><path d="M12 1l3.4 7 7.6 1.1-5.5 5.4 1.3 7.5-6.8-3.6L5.2 22l1.3-7.5L1 9.1 8.6 8Z"/></svg> {{ number_format($house->score,2) }}</span>
                            @else
                                <span class="text-xs font-semibold text-slate-500">No reviews</span>
                            @endif
                        </div>
                        <p class="mt-2 flex items-center gap-1.5 text-sm font-semibold text-slate-600">
                            <svg width="18" height="18" viewBox="0 0 24 24" stroke="#087D9B" stroke-width="2" fill="none" aria-hidden="true"><path d="M12 22s8-8 8-13a8 8 0 1 0-16 0c0 5 8 13 8 13Z"/><circle cx="12" cy="9" r="3"/></svg>
                            {{ $house->area ? $house->area.', ' : '' }}Al Hoceima
                        </p>
                        <ul class="fv-facts">
                            @foreach($features as [$field,$label,$icon])
                                <li>
                                    <svg width="19" height="19" viewBox="0 0 24 24" stroke="#087D9B" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" fill="none" aria-hidden="true"><path d="{{ $icon }}"/></svg>
                                    {{ $house->$field }} {{ $label }}{{ $house->$field==1?'':'s' }}
                                </li>
                            @endforeach
                        </ul>
                        <div class="fv-row fv-bottom">
                            <p class="text-sm"><strong class="text-lg font-extrabold">{{ $cash($house->price_per_night) }} MAD</strong> / night</p>
                            <a class="fv-action fv-primary" href="{{ $url }}">View home <svg width="18" height="18" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" fill="none" aria-hidden="true"><path d="M4 12h16M13 5l7 7-7 7"/></svg></a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        @if($houses->hasPages())<div class="mt-8">{{ $houses->links() }}</div>@endif
    @endif
</section>
@endsection
