@extends('layouts.main')
@section('content')
@php
    $icons = [
        'calendar'=>'M4 5h16v16H4zM4 10h16M8 3v4m8-4v4',
        'bag'=>'M5 7h14q2 0 2 2v10H3V9q0-2 2-2ZM9 7V4h6v3M8 7v12m8-12v12',
        'heart'=>'M12 21 3.7 12.5C-1 7 6 0 12 6.6 18 0 25 7 20.3 12.5Z',
        'star'=>'M12 2l3 6.4 7 .9-5 4.9 1.3 7L12 18l-6.3 3.2L7 14.2 2 9.3l7-.9Z',
        'user'=>'M16 7a4 4 0 1 1-8 0 4 4 0 1 1 8 0ZM4 21q0-8 8-8t8 8Z',
        'pin'=>'M20 10q0 5-8 12Q4 15 4 10a8 8 0 1 1 16 0ZM15 10a3 3 0 1 1-6 0 3 3 0 1 1 6 0Z',
        'arrow'=>'M4 12h16m-6-6 6 6-6 6',
        'next'=>'m9 6 6 6-6 6',
    ];
    $tripsUrl = route('trips.index');
    $futureUrl = route('trips.index',['tab'=>'upcoming']);
    $savedUrl = route('favorites.index');
    $reviewsUrl = route('client.dashboard',['reviews'=>1]).'#reviews';
    $stats = [
        ['calendar','Total bookings',$total,$tripsUrl],
        ['bag','Upcoming trips',$upcoming,$futureUrl],
        ['heart','Favorite homes',$savedCount,$savedUrl],
        ['star','My reviews',$reviews->total(),$reviewsUrl],
    ];
    $actions = [
        ['bag','My trips',$tripsUrl],['heart','My favorites',$savedUrl],
        ['star','My reviews',$reviewsUrl],['user','Edit profile',route('profile.edit')],
    ];
    $price = fn($n) => rtrim(rtrim(number_format($n,2,'.',','),'0'),'.');
    $fallback = asset('houses/default.jpg');
    if ($trip) {
        $start = new DateTimeImmutable($trip->start_date);
        $end = new DateTimeImmutable($trip->end_date);
        $dates = $start->format($start->format('Y-m') === $end->format('Y-m') ? 'j' : 'j M Y').' – '.$end->format('j M Y');
    }
    $photo = auth()->user()->photo;
    $tones = [
        'calendar'=>'bg-cyan-50 text-cyan-700', 'bag'=>'bg-emerald-50 text-emerald-700',
        'heart'=>'bg-rose-50 text-rose-600', 'star'=>'bg-amber-50 text-amber-600',
    ];
@endphp

@section('client-bell')
    <button type="button" popovertarget="client-alerts" aria-label="Booking notifications"
        class="relative grid size-11 place-items-center rounded-full text-[#072237] hover:bg-cyan-50">
        <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true">
            <path d="M4 17h16l-2-4V9a6 6 0 0 0-12 0v4ZM10 21h4M12 2v1"/>
        </svg>
        <span hidden data-alert-dot class="absolute right-2 top-2 size-2.5 rounded-full border-2 border-white bg-rose-500"></span>
    </button>
@endsection

<aside popover id="client-alerts" data-client="{{ auth()->id() }}" aria-label="Notifications" class="max-h-[70vh] overflow-y-auto rounded-2xl border border-slate-200 bg-white p-5 text-[#072237] shadow-xl">
    <h2 class="mb-3 text-lg font-extrabold">Notifications</h2>
    @forelse($notifications as $notice)
        <a href="{{ $futureUrl }}" data-booking-alert="{{ $notice->id }}" class="mb-2 flex items-center gap-3 rounded-xl bg-cyan-50 p-3 hover:bg-cyan-100">
            <span class="rounded-full bg-emerald-100 px-2 py-1 text-emerald-800" aria-hidden="true">✓</span>
            <span class="min-w-0 break-words"><strong class="block">Booking confirmed</strong>{{ $notice->title }}
                <small class="block text-slate-600">{{ date('j M Y', strtotime($notice->start_date)) }} – {{ date('j M Y', strtotime($notice->end_date)) }}</small>
            </span>
            <span class="ml-auto shrink-0 rounded-full bg-white px-2 py-1 text-xs font-bold text-slate-600" data-read-label hidden>✓ Read</span>
            <span class="ml-auto" data-unread-arrow aria-hidden="true">›</span>
        </a>
    @empty
        <p class="text-sm text-slate-600">No notifications.</p>
    @endforelse
</aside>
<style>
#client-alerts [data-read]{background:#f1f5f9;color:#475569}
#client-alerts [data-read]:hover{background:#e2e8f0}
#client-alerts [data-read] [data-unread-arrow]{display:none}
#client-alerts{position:fixed;inset:84px max(4vw,calc((100vw - 1280px)/2)) auto auto;margin:0;width:min(92vw,340px);overflow-wrap:anywhere}
main:has(#dr-client){background:linear-gradient(#edf7fb,#f7fafc)}
#dr-client{color:#072237;overflow-wrap:anywhere}
#dr-client .dc-card{box-shadow:0 5px 16px #07223709;border-radius:16px;border:1px solid #dbe7ed;background:white;min-width:0}
#dr-client .dc-title{display:flex;flex-wrap:wrap;gap:4px 12px;justify-content:space-between;align-items:center;margin-bottom:14px;min-height:38px}
#dr-client .dc-title h2{font-size:clamp(21px,2vw,28px);font-weight:800;line-height:1.2;letter-spacing:-.04em}
#dr-client .dc-title a{font-weight:800;font-size:14px;color:#087d9b;padding:6px 0}
#dr-client .dc-title a:hover{text-decoration:underline}
#dr-client .dc-pill{display:inline-flex;align-items:center;justify-content:center;gap:10px;padding:11px 22px;border-radius:999px;font-weight:800;min-height:46px}
#dr-client .dc-row{display:grid;gap:24px}
#dr-client .dc-photo{background:#eaf4f7;border-radius:14px;overflow:hidden}
#dr-client .dc-photo img{width:100%;height:100%;object-fit:cover}
#dr-client svg{flex:none}
#dr-client :is(a,button,summary):focus-visible{outline:3px solid #087d9b;outline-offset:3px;box-shadow:0 0 0 3px white}
#dr-client dialog{margin:auto;width:min(92vw,460px);max-height:88dvh;border-radius:22px;padding:24px;color:#072237;background:white;overflow:auto}
#dr-client dialog::backdrop{background:#072237a8}
#dr-client [hidden]{display:none!important}
@media(min-width:960px){#dr-client .dc-row{grid-template-columns:minmax(0,2fr) minmax(280px,1fr)}}
@media(prefers-reduced-motion:no-preference){
 #dr-client a.dc-card,#dr-client .dc-photo img{transition:transform .25s,border-color .25s}
 #dr-client a.dc-card:hover{transform:translateY(-3px);border-color:#087d9b}
 #dr-client a:hover .dc-photo img{transform:scale(1.04)}
}
#dr-client{display:flex;flex-direction:column;gap:clamp(22px,2vw,30px);width:92%;max-width:1280px;margin:0 auto;padding:24px 0 64px}
#dr-client>*{min-width:0}
#dr-client .dc-title{margin-bottom:12px}
#dr-client .dc-stats,#dr-client .dc-saved-grid,#dr-client .dc-bottom{display:grid;gap:clamp(14px,1.6vw,24px);grid-template-columns:minmax(0,1fr)}
#dr-client .dc-stats{grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin-top:-6px}
#dr-client [data-stat]{display:flex;flex-direction:row;align-items:center;gap:14px;padding:clamp(15px,1.5vw,22px)}
#dr-client [data-stat] strong{line-height:1.15}
#dr-client [data-stat] span span{color:#465d6c}
#dr-client .dc-trip{display:grid;grid-template-columns:minmax(0,1fr)}
#dr-client .dc-trip .dc-photo{aspect-ratio:16/9;position:relative}
#dr-client .dc-empty{display:flex;align-items:center;gap:22px;padding:clamp(22px,3vw,42px);background:linear-gradient(110deg,#f1fbfd,#fff);border-color:#cde6ed}
#dr-client .dc-empty-icon{display:grid;place-items:center;flex:none;width:68px;height:68px;border-radius:50%;background:#d7f6fd;color:#087d9b}
#dr-client .dc-saved-grid .dc-photo{aspect-ratio:16/10;border-radius:0}
#dr-client .dc-saved-grid h3{font-size:clamp(17px,1.5vw,20px)}
#dr-client .dc-bottom>section{display:flex;flex-direction:column;min-width:0;align-self:start;width:100%}
#dr-client .dc-bottom .dc-card{min-height:146px;margin-bottom:0}
#dr-client .dc-bottom article+article{margin-top:16px}
#dr-client .dc-recommend{display:grid;grid-template-columns:minmax(0,42%) minmax(0,1fr) 20px;align-items:center;gap:16px;padding:10px 18px 10px 10px}
#dr-client .dc-recommend .dc-photo{height:124px;aspect-ratio:auto;position:relative}
#dr-client .dc-recommend img{position:absolute;inset:0}
#dr-client .dc-recommend svg{display:block}
#dr-client .dc-recommend div+div{padding:0}
#dr-client .dc-recommend p{margin-top:5px;color:#455868}
#dr-client .dc-bottom #reviews>.dc-card{display:flex;flex-direction:column;justify-content:center}
@media(min-width:640px){
 #dr-client .dc-trip{grid-template-columns:52% minmax(0,1fr)}
 #dr-client .dc-trip .dc-photo{aspect-ratio:auto;min-height:230px}
 #dr-client .dc-saved-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media(min-width:800px){
 #dr-client .dc-saved-grid{grid-template-columns:repeat(3,minmax(0,1fr))}
}
@media(min-width:940px){
 #dr-client .dc-stats{grid-template-columns:repeat(4,minmax(0,1fr))}
 #dr-client .dc-bottom{grid-template-columns:minmax(0,1fr) minmax(0,1.08fr)}
 #dr-client .dc-row{grid-template-columns:minmax(0,2fr) minmax(280px,1fr);gap:clamp(24px,2.5vw,36px)}
}
@media(max-width:639px){
 #dr-client [data-stat]{padding:14px;gap:8px;flex-direction:column;align-items:flex-start}
 #dr-client .dc-empty{flex-direction:column;text-align:center;gap:12px}
 #dr-client .dc-recommend{grid-template-columns:38% minmax(0,1fr);gap:12px;min-height:0;padding:9px}
 #dr-client .dc-recommend .dc-photo{height:116px}
 #dr-client .dc-recommend svg{display:none}
 #dr-client .dc-recommend h3{font-size:16px}
 #dr-client .dc-title h2{font-size:20px}
}
</style>
<section id="dr-client" data-client-home class="mx-auto">
    <svg class="absolute h-0 w-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
        <defs>
            @foreach($icons as $key=>$path)
                <symbol id="dc-{{ $key }}" viewBox="0 0 24 24">
                    <path d="{{ $path }}" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
                </symbol>
            @endforeach
        </defs>
    </svg>
    <header class="relative isolate grid grid-cols-[auto_minmax(0,1fr)] lg:grid-cols-[auto_minmax(0,1fr)_auto] items-center gap-4 overflow-hidden rounded-2xl bg-[#072237] px-4 py-8 text-white sm:gap-6 sm:px-9 sm:py-12">
        <img alt="" src="{{ asset('darrif/client-coast.webp') }}" class="absolute inset-0 -z-20 h-full w-full object-cover">
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#072237] via-[#072237]/75 to-[#072237]/20"></div>
        <a href="{{ route('profile.edit') }}#profile-photo" aria-label="Edit profile photo"
            class="relative grid size-16 shrink-0 place-items-center overflow-hidden rounded-full border-[3px] border-white bg-cyan-100 text-3xl font-extrabold text-[#072237] shadow-md sm:size-24 lg:size-28">
            {{ mb_strtoupper(mb_substr($firstName,0,1)) }}
            @if(filled($photo))
                <img alt="" class="absolute inset-0 size-full object-cover" src="{{ asset('storage/'.ltrim($photo,'/')) }}">
            @endif
        </a>
        <div>
            <p class="text-xs font-bold uppercase tracking-[.18em]">My dashboard</p>
            <h1 class="my-2 text-2xl font-extrabold leading-tight tracking-tight sm:text-4xl lg:text-5xl">Welcome back, {{ $firstName }}</h1>
            <p class="text-sm font-medium sm:text-lg">Your trips, saved homes and reviews in one place.</p>
        </div>
        <a href="{{ route('houses.index') }}" class="col-span-2 inline-flex min-h-12 items-center justify-center gap-3 rounded-full bg-white px-6 py-3 font-extrabold text-[#072237] shadow-lg transition-colors hover:bg-cyan-50 focus-visible:ring-4 focus-visible:ring-cyan-300 sm:justify-self-start lg:col-span-1">
            <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="#087D9B" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m16 8-3 6-5 2 3-6Z"/></svg>
            Explore homes
            <svg width="22" height="22" class="text-[#087D9B]" aria-hidden="true"><use href="#dc-arrow"/></svg>
        </a>
    </header>
    <div class="dc-stats">
        @foreach($stats as [$icon,$label,$value,$link])
            <a href="{{ $link }}" data-stat class="dc-card flex flex-col items-start gap-2 p-4 sm:flex-row sm:items-center sm:gap-4 xl:p-6">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl {{ $tones[$icon] }} sm:h-14 sm:w-14">
                    <svg width="27" height="27" aria-hidden="true"><use href="#dc-{{ $icon }}"/></svg>
                </span>
                <span><strong class="block text-3xl font-extrabold tracking-tight">{{ $value }}</strong><span class="text-sm font-semibold">{{ $label }}</span></span>
            </a>
        @endforeach
    </div>

    <div class="dc-row" id="bookings" style="scroll-margin-top:110px">
        <section class="flex min-w-0 flex-col">
            <div class="dc-title">
                <h2>{{ $trip && $start->format('Y-m-d') < $today ? 'Your current stay' : 'Your next trip' }}</h2>
                <a href="{{ $tripsUrl }}">All trips →</a>
            </div>
            @if($trip)
                <article class="dc-card dc-trip flex-1 overflow-hidden">
                    <div class="dc-photo relative aspect-[16/9] sm:aspect-auto sm:min-h-60">
                        <img class="absolute inset-0" src="{{ $trip->cover ? asset($trip->cover) : $fallback }}" data-fallback="{{ $fallback }}" alt="">
                    </div>
                    <div class="min-w-0 self-center p-5">
                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-800">Confirmed</span>
                        <h3 class="mb-3 mt-4 text-2xl font-extrabold tracking-tight">{{ $trip->title }}</h3>
                        <p class="mb-3 flex items-center gap-2 text-sm">
                            <svg width="18" height="18" class="text-[#087D9B]" aria-hidden="true"><use href="#dc-pin"/></svg>
                            {{ $trip->area ? $trip->area.', ' : '' }}Al Hoceima
                        </p>
                        <dl class="space-y-2 border-t border-slate-100 pt-3 text-sm">
                            @foreach(['Check-in'=>$start,'Check-out'=>$end] as $label=>$date)
                                <div class="flex flex-wrap justify-between gap-1"><dt>{{ $label }}</dt><dd class="font-bold">{{ $date->format('j M Y') }}</dd></div>
                            @endforeach
                        </dl>
                        <p class="mt-2 text-sm">{{ $trip->nights }} {{ Str::plural('night',$trip->nights) }} · {{ $trip->guests }} {{ Str::plural('guest',$trip->guests) }}</p>
                        <a href="{{ $futureUrl }}" data-view-trip="dc-trip" class="mt-4 flex min-h-11 w-full items-center justify-center rounded-xl bg-[#087D9B] font-bold text-white hover:bg-[#072237]">View trip →</a>
                    </div>
                </article>
                <dialog id="dc-trip" aria-labelledby="dc-name">
                    <div class="flex items-start justify-between gap-2">
                        <h3 id="dc-name" class="text-2xl font-extrabold">{{ $trip->title }}</h3>
                        <button type="button" aria-label="Close trip" class="h-11 w-11 shrink-0 rounded-full bg-slate-100 text-2xl" autofocus>×</button>
                    </div>
                    <p class="mb-4 text-sm text-slate-600">Confirmed</p>
                    <dl>
                        @foreach(['Check-in'=>$start->format('j M Y'),'Check-out'=>$end->format('j M Y'),'Guests'=>$trip->guests,'Nights'=>$trip->nights,'Total'=>$price($trip->total).' MAD'] as $name=>$value)
                            <div class="flex flex-wrap justify-between gap-2 border-t border-slate-100 py-3"><dt>{{ $name }}</dt><dd class="font-bold">{{ $value }}</dd></div>
                        @endforeach
                    </dl>
                    <a class="dc-pill mt-3 w-full bg-[#25CDF7]" href="{{ $futureUrl }}">Manage in My trips →</a>
                </dialog>
            @else
                <div class="dc-card dc-empty flex-1">
                    <span class="dc-empty-icon"><svg width="32" height="32" aria-hidden="true"><use href="#dc-bag"/></svg></span>
                    <div><h3 class="text-xl font-bold">Plan your next stay</h3>
                    <p class="mt-2 text-slate-600">Your next confirmed booking will appear here.</p>
                    <a href="{{ route('houses.index') }}" class="dc-pill mt-5 bg-[#072237] text-white hover:bg-[#087D9B]">Find a home →</a></div>
                </div>
            @endif
        </section>
        <nav class="flex min-w-0 flex-col" aria-label="Quick actions">
            <div class="dc-title"><h2>Quick actions</h2></div>
            <div class="dc-card grid flex-1 divide-y divide-slate-100 px-4">
                @foreach($actions as [$icon,$label,$link])
                    <a href="{{ $link }}" class="flex min-h-14 items-center gap-3 py-3 font-bold hover:text-[#087D9B]">
                        <svg width="23" height="23" class="text-[#087D9B]" aria-hidden="true"><use href="#dc-{{ $icon }}"/></svg>
                        {{ $label }}
                        <svg class="ml-auto" width="17" height="17" aria-hidden="true"><use href="#dc-next"/></svg>
                    </a>
                @endforeach
            </div>
        </nav>
    </div>

    <section id="dc-saved" class="scroll-mt-28">
        <div class="dc-title"><h2>{{ $sqlite ? 'Recent favorites' : 'Favorite homes' }}</h2><a href="{{ $savedUrl }}">View all →</a></div>
        @if(session('favorite_notice'))
            <p role="status" class="mb-3 rounded-xl bg-cyan-50 p-3">{{ session('favorite_notice') }}</p>
        @endif
        <div class="dc-saved-grid">
            @forelse($favorites as $home)
                <article class="dc-card relative overflow-hidden">
                    <a class="group block" href="{{ route('houses.show',$home->id) }}">
                        <div class="dc-photo aspect-[8/5]">
                            <img alt="" loading="lazy" src="{{ $home->cover ? asset($home->cover) : $fallback }}" data-fallback="{{ $fallback }}">
                        </div>
                        <div class="p-4">
                            <h3 class="text-xl font-extrabold tracking-tight group-hover:text-[#087D9B]">{{ $home->title }}</h3>
                            <p class="mt-1 text-sm">{{ $price($home->price_per_night) }} MAD / night</p>
                        </div>
                    </a>
                    <form action="{{ route('favorites.update',$home->id) }}" method="POST" class="absolute right-3 top-3">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="saved" value="0">
                        <button type="submit" aria-label="Remove {{ $home->title }} from favorites" title="Remove from favorites"
                            class="grid h-11 w-11 place-items-center rounded-full bg-white text-[#087D9B] shadow-sm hover:text-rose-600">
                            <svg width="23" height="23" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="{{ $icons['heart'] }}"/></svg>
                        </button>
                    </form>
                </article>
            @empty
                <p class="dc-card col-span-full p-6">Tap the heart on a home to save it here. <a href="{{ route('houses.index') }}" class="font-bold text-[#087D9B] underline">Browse homes</a></p>
            @endforelse
        </div>
    </section>

    <div class="dc-bottom">
        <section id="reviews" class="min-w-0 scroll-mt-28">
            <div class="dc-title">
                <h2>{{ $allReviews ? 'My reviews' : 'My latest review' }}</h2>
                @if($reviews->total()>1)
                    <a href="{{ $allReviews ? route('client.dashboard').'#reviews' : $reviewsUrl }}">{{ $allReviews ? 'Show latest' : 'View all →' }}</a>
                @endif
            </div>
            @forelse($reviews as $review)
                @php($reply = $review->reply ?? $review->replay ?? null)
                <article class="dc-card mb-4 p-5">
                    <div class="flex gap-1" role="img" aria-label="{{ $review->rating }} out of 5 stars">
                        @for($i=1;$i<=5;$i++)
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="{{ $i<=$review->rating ? '#ffb300' : '#cbd5e1' }}" aria-hidden="true"><path d="{{ $icons['star'] }}"/></svg>
                        @endfor
                    </div>
                    <h3 class="mt-2 text-lg font-extrabold">{{ $review->title }}</h3>
                    <p dir="auto" class="mt-1 whitespace-pre-line italic">“{{ $review->comment }}”</p>
                    @if(trim((string)$reply) !== '')
                        <details class="mt-3">
                            <summary class="cursor-pointer text-sm font-bold text-[#087D9B] underline">View host reply</summary>
                            <p dir="auto" class="mt-3 whitespace-pre-line rounded-xl bg-cyan-50 p-4">{{ $reply }}</p>
                        </details>
                    @endif
                </article>
            @empty
                <div class="dc-card p-5">No reviews yet. <a class="font-bold text-[#087D9B] underline" href="{{ route('trips.index',['tab'=>'past']) }}">Review a past stay</a></div>
            @endforelse
            @if($allReviews && $reviews->hasPages())
                <nav aria-label="Review pages" class="flex flex-wrap justify-between gap-3 text-sm font-bold text-[#087D9B]">
                    @if($reviews->previousPageUrl())<a class="py-3" href="{{ $reviews->previousPageUrl() }}">← Newer reviews</a>@endif
                    @if($reviews->nextPageUrl())<a class="ml-auto py-3" href="{{ $reviews->nextPageUrl() }}">Older reviews →</a>@endif
                </nav>
            @endif
        </section>
        <section class="min-w-0">
            <div class="dc-title"><h2>Recommended for you</h2></div>
            @if($suggestion)
                <a href="{{ route('houses.show',$suggestion->id) }}" class="dc-card dc-recommend">
                    <div class="dc-photo aspect-[8/5]"><img alt="" loading="lazy" src="{{ $suggestion->cover ? asset($suggestion->cover) : $fallback }}" data-fallback="{{ $fallback }}"></div>
                    <div class="px-2 pb-3 sm:p-0">
                        <h3 class="text-lg font-extrabold">{{ $suggestion->title }}</h3>
                        <p class="text-sm">{{ $price($suggestion->price_per_night) }} MAD / night</p>
                    </div>
                    <svg class="mr-3 hidden sm:block" width="20" height="20" aria-hidden="true"><use href="#dc-next"/></svg>
                </a>
            @else
                <a href="{{ route('houses.index') }}" class="dc-card block p-5 font-bold text-[#087D9B]">Explore all homes →</a>
            @endif
        </section>
    </div>
</section>
@endsection
