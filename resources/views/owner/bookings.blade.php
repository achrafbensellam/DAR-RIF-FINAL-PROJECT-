@extends('layouts.main')
@section('content')
@php
    $tiles = [
        'pending'=>['Pending','#a85a08','#fff5df','M12 7v5l4 2 M12 2a10 10 0 1 0 0 20 10 10 0 1 0 0-20'],
        'confirmed'=>['Confirmed','#087844','#e5faec','M7 12l3 3 7-7 M12 2a10 10 0 1 0 0 20 10 10 0 1 0 0-20'],
        'completed'=>['Completed','#087d9b','#ddf8fa','M5 22V4q4-3 8 0t8 0v11q-4 3-8 0t-8 0 M10 3v11m6-9v11M5 9q4-3 8 0t8 0'],
        'cancelled'=>['Cancelled','#445468','#eef2f7','M5 5l14 14 M12 2a10 10 0 1 0 0 20 10 10 0 1 0 0-20'],
        'refused'=>['Declined','#b42335','#fff0f2','M6 6l12 12M18 6L6 18'],
    ];
    $cash = fn($v) => rtrim(rtrim(number_format($v,2,'.',','),'0'),'.').' MAD';
    $date = fn($v) => (new DateTimeImmutable((string)$v))->format('j M Y');
    $deadline = fn($b) => $b->created_at ? $b->created_at->getTimestamp()+172800 : 0;
    $link = fn($key) => route('owner.bookings.index',array_merge($params,['status'=>$key])).'#booking-list';
    $calendar = 'M3 5h18v16H3zM7 3v4m10-4v4M3 10h18';
@endphp
<style>
#dr-inbox{width:min(92%,1280px);margin:auto;color:#072237;padding:28px 0 70px;overflow-wrap:anywhere}
#dr-inbox *{box-sizing:border-box}
#dr-inbox svg{display:inline-block;flex:none;vertical-align:middle}
#dr-inbox :is(button,input,select,a):focus-visible{outline:3px solid #087d9b;outline-offset:2px}
#dr-inbox input[type=hidden],#dr-inbox [hidden]{display:none!important}
#dr-inbox .ib-head{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:18px;margin:14px 0 24px}
#dr-inbox .ib-head h1{font-weight:800;letter-spacing:-.05em;line-height:1.15;font-size:clamp(34px,4vw,48px)}
#dr-inbox .ib-filters{display:flex;flex-wrap:wrap;gap:10px;align-items:end;max-width:100%}
#dr-inbox label{display:block;font-size:12px;color:#42566b;font-weight:700;min-width:0}
#dr-inbox :is(input,select){display:block;border:1px solid #c5d0db;border-radius:12px;background-color:white;color:#072237;font-size:15px;line-height:1.4;font-weight:600;padding:10px 12px;min-height:46px;width:100%;min-width:0;margin:4px 0 0}
#dr-inbox select{padding-right:36px;max-width:245px}
#dr-inbox .ib-button{display:inline-flex;align-items:center;justify-content:center;gap:7px;border-radius:14px;min-height:46px;padding:10px 18px;font-weight:800;font-size:14px;background:#072237;color:white;cursor:pointer}
#dr-inbox .ib-button:hover{filter:brightness(.94)}
#dr-inbox .ib-button:disabled{opacity:.55;cursor:wait}
#dr-inbox .ib-primary{background:#25cdf7;color:#072237;flex:1}
#dr-inbox .ib-danger{background:white;color:#b31e31;border:1px solid #d0545f}
#dr-inbox .ib-stats{display:grid;gap:15px;grid-template-columns:repeat(4,minmax(0,1fr));margin-bottom:26px}
#dr-inbox .ib-tile{display:flex;align-items:center;gap:16px;padding:18px;border-radius:16px;background:white;border:1px solid #dae3eb;font-size:14px;font-weight:600}
#dr-inbox .ib-tile strong{display:block;font-size:29px;line-height:1.15;margin-top:3px;font-weight:800}
#dr-inbox .ib-tile:hover{border-color:#087d9b}
#dr-inbox .ib-icon{width:54px;height:54px;display:grid;place-items:center;border-radius:16px;flex:none}
#dr-inbox .ib-grid{display:grid;grid-template-columns:minmax(0,1.7fr) minmax(365px,1fr);gap:20px;align-items:start}
#dr-inbox .ib-panel{min-width:0;background:white;border:1px solid #dce5ec;border-radius:20px;box-shadow:0 4px 20px #07223708;padding:15px;scroll-margin-top:110px}
#dr-inbox .ib-tabs{display:flex;align-items:center;gap:18px;border-bottom:1px solid #e0e7ef;margin:0 6px 16px;flex-wrap:wrap;row-gap:2px}
#dr-inbox .ib-tabs a{font-size:14px;font-weight:600;display:inline-flex;align-items:center;gap:5px;min-height:48px;border-bottom:3px solid transparent}
#dr-inbox .ib-tabs a[aria-current]{border-bottom-color:#25cdf7;font-weight:800}
#dr-inbox .ib-search{margin-left:auto;min-width:44px;min-height:44px}
#dr-inbox .ib-card{display:grid;grid-template-columns:clamp(105px,12vw,166px) minmax(0,1fr) auto 14px;align-items:center;gap:14px;border:1px solid #dce4ec;border-radius:15px;padding:10px;margin-top:12px;background:white}
#dr-inbox .ib-card:hover{border-color:#93bcc9}
#dr-inbox .ib-card[aria-current]{background:#eefcff;border-color:#087d9b}
#dr-inbox .ib-photo{height:106px;width:100%;object-fit:cover;border-radius:10px;background:#e3f0f4}
#dr-inbox .ib-title{font-size:17px;letter-spacing:-.025em;font-weight:800;line-height:1.3}
#dr-inbox .ib-meta{display:flex;align-items:center;gap:6px;font-size:13px;margin-top:7px;color:#405468}
#dr-inbox .ib-end{text-align:right;font-size:16px;font-weight:800}
#dr-inbox .ib-label{display:inline-flex;align-items:center;gap:5px;border-radius:99px;padding:6px 10px;font-size:12px;font-weight:800}
#dr-inbox .ib-detail{position:sticky;top:100px;padding:22px}
#dr-inbox .ib-line{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:9px}
#dr-inbox .ib-rule{border-top:1px solid #dce5ec;margin-top:18px;padding-top:18px}
#dr-inbox .ib-avatar{height:62px;width:62px;border-radius:50%;display:grid;place-items:center;background:#dbf7ff;font-size:25px;font-weight:800;object-fit:cover;flex:none}
#dr-inbox .ib-buttons{display:flex;flex-wrap:wrap;gap:10px}
#dr-inbox .ib-actions{flex:1;min-width:0}
#dr-inbox dialog{border:0;border-radius:21px;margin:auto;padding:26px;background:white;width:min(92vw,440px);color:#072237;box-shadow:0 20px 60px #07223730}
#dr-inbox dialog::backdrop{background:#07223795}
#dr-inbox .ib-return{display:none}
@media(max-width:1150px){
 #dr-inbox .ib-tabs{gap:10px}
 #dr-inbox .ib-tabs a{font-size:13px}
 #dr-inbox .ib-card{gap:10px;grid-template-columns:100px minmax(0,1fr) auto}
 #dr-inbox .ib-arrow{display:none}
 #dr-inbox .ib-tile{gap:10px;padding:14px}
}
@media(max-width:970px){
 #dr-inbox .ib-grid{grid-template-columns:1fr}
 #dr-inbox .ib-detail{position:static}
 #dr-inbox .ib-return{display:block}
 #dr-inbox .ib-card{grid-template-columns:140px minmax(0,1fr) auto}
 #dr-inbox .ib-stats{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
 #dr-inbox .ib-filters{width:100%}
 #dr-inbox .ib-filters label{flex:1}
 #dr-inbox select{max-width:none}
}
@media(max-width:640px){
 #dr-inbox{padding-top:16px;width:93%}
 #dr-inbox .ib-panel{padding:12px}
 #dr-inbox .ib-detail{padding:16px}
 #dr-inbox .ib-card{grid-template-columns:80px minmax(0,1fr);gap:7px 12px;padding:9px}
 #dr-inbox .ib-photo{grid-row:span 2;height:100%;max-height:128px}
 #dr-inbox .ib-end{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:6px;font-size:14px;text-align:left}
 #dr-inbox .ib-end .ib-label{padding:3px 6px;font-size:11px}
 #dr-inbox .ib-tabs{gap:0 14px;margin:0 0 10px}
 #dr-inbox .ib-tabs a{min-height:40px}
 #dr-inbox .ib-meta{font-size:12px;margin-top:5px}
 #dr-inbox .ib-title{font-size:16px}
 #dr-inbox .ib-tile{padding:12px 9px;font-size:12px;gap:8px}
 #dr-inbox .ib-tile strong{font-size:23px}
 #dr-inbox .ib-icon{height:36px;width:36px;border-radius:10px}
 #dr-inbox .ib-icon svg{width:21px}
 #dr-inbox .ib-filters{display:grid;grid-template-columns:minmax(0,1fr) auto}
 #dr-inbox .ib-filters label:first-of-type{grid-column:1/-1}
 #dr-inbox .ib-button{padding:10px 13px}
 #dr-inbox :is(input,select){font-size:16px}
}
@media(max-width:360px){
 #dr-inbox .ib-photo{display:none}
 #dr-inbox .ib-card{grid-template-columns:1fr}
 #dr-inbox .ib-icon{width:28px;height:32px}
 #dr-inbox .ib-avatar{height:45px;width:45px}
}
</style>
<section id="dr-inbox">
    <a href="{{ route('owner.dashboard') }}" class="inline-flex min-h-11 items-center gap-2 text-sm font-bold hover:underline"><span class="text-xl text-[#087D9B]">←</span> Owner dashboard</a>
    <header class="ib-head">
        <h1>Bookings</h1>
        <form action="{{ route('owner.bookings.index') }}" method="GET" class="ib-filters">
            <input type="hidden" name="status" value="{{ $status }}">
            @if(isset($params['q']))<input type="hidden" name="q" value="{{ $params['q'] }}">@endif
            <label>Property
                <select name="house">
                    <option value="">All homes</option>
                    @foreach($homes as $id=>$name)
                        <option value="{{ $id }}" @selected(($params['house'] ?? '') == $id)>{{ $name }}</option>
                    @endforeach
                </select>
            </label>
            <label>Check-in month
                <input type="month" name="month" value="{{ $params['month'] ?? '' }}" placeholder="YYYY-MM">
            </label>
            <button class="ib-button">Apply</button>
        </form>
    </header>
    @if(session('booking_notice'))
        <p role="status" class="mb-5 rounded-xl bg-emerald-50 p-4 font-semibold text-emerald-900">{{ session('booking_notice') }}</p>
    @endif
    @if($errors->any())
        <p role="alert" class="mb-5 rounded-xl bg-red-50 p-4 text-red-800">{{ $errors->first() }}</p>
    @endif
    <div class="ib-stats">
        @foreach(array_slice($tiles,0,4,true) as $key=>[$label,$ink,$tint,$path])
            <a class="ib-tile" href="{{ $link($key) }}">
                <span class="ib-icon" style="background:{{ $tint }};color:{{ $ink }}">
                    <svg width="29" height="29" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linejoin="round" stroke-linecap="round" fill="none" aria-hidden="true"><path d="{{ $path }}"/></svg>
                </span>
                <span>{{ $label }}<strong>{{ $counts[$key] ?? 0 }}</strong></span>
            </a>
        @endforeach
    </div>
    <div class="ib-grid">
        <section id="booking-list" class="ib-panel" aria-label="Booking list">
            <nav class="ib-tabs" aria-label="Booking status">
                @foreach(['all'=>'All','pending'=>'Pending','confirmed'=>'Confirmed','completed'=>'Completed','refused'=>'Declined','cancelled'=>'Cancelled'] as $key=>$label)
                    <a href="{{ $link($key) }}" @if($key===$status) aria-current="page" @endif>{{ $label }} @if($key==='pending'){{ $counts['pending'] ?? 0 }}@endif</a>
                @endforeach
                <button type="button" data-find aria-label="Search bookings" class="ib-search" aria-controls="ib-query" aria-expanded="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg>
                </button>
            </nav>
            <form id="ib-query" action="{{ route('owner.bookings.index') }}" method="get" class="mb-4 flex items-end gap-2">
                @foreach(['house','month','status'] as $key)
                    @if(isset($params[$key]))<input type="hidden" name="{{ $key }}" value="{{ $params[$key] }}">@endif
                @endforeach
                <label class="flex-1">Guest, property or booking number
                    <input type="search" maxlength="100" name="q" value="{{ $params['q'] ?? '' }}" placeholder="Search bookings">
                </label>
                <button class="ib-button">Search</button>
            </form>
            @if(count($params)>1)
                <a class="inline-block py-2 text-sm font-bold text-[#087D9B] underline" href="{{ route('owner.bookings.index',['status'=>'all']) }}">Clear filters</a>
            @endif
            @forelse($bookings as $b)
                @php
                    [$label,$ink,$tint] = $tiles[$b->status] ?? [ucfirst($b->status),'#072237','#eee'];
                    $cover = $b->house->photos->first()?->path ?: 'houses/default.jpg';
                @endphp
                <a data-row="{{ $b->id }}" href="{{ route('owner.bookings.index',$params+['page'=>$bookings->currentPage(),'selected'=>$b->id]) }}#booking-detail"
                   class="ib-card" @if($chosen->id===$b->id) aria-current="true" @endif>
                    <img class="ib-photo" src="{{ asset($cover) }}" alt="" loading="lazy">
                    <div class="min-w-0">
                        <h2 class="ib-title">{{ $b->house->title }}</h2>
                        <p class="ib-meta">
                            <svg width="17" height="17" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" fill="none" aria-hidden="true"><circle cx="12" cy="7" r="4"/><path d="M4 21a8 8 0 0 1 16 0Z"/></svg>
                            {{ $b->user?->name ?? 'Guest' }}
                        </p>
                        <p class="ib-meta">
                            <svg width="17" height="17" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" fill="none" aria-hidden="true"><path d="{{ $calendar }}"/></svg>
                            {{ $date($b->start_date) }} – {{ $date($b->end_date) }} · {{ $b->guests }} {{ $b->guests==1?'guest':'guests' }}
                        </p>
                    </div>
                    <div class="ib-end">
                        <strong class="block">{{ $cash($b->total) }}</strong>
                        <span class="ib-label" style="color:{{ $ink }};background:{{ $tint }}">
                            @if($b->status==='pending')
                                <span data-deadline="{{ $deadline($b) }}">Pending · {{ max(0,ceil(($deadline($b)-time())/3600)) }}h left</span>
                            @else
                                {{ $label }}
                            @endif
                        </span>
                    </div>
                    <span aria-hidden="true" class="ib-arrow text-2xl">›</span>
                </a>
            @empty
                <div class="px-4 py-12 text-center">
                    <h2 class="ib-title">No matching bookings</h2>
                    <a class="mt-4 inline-block font-bold text-[#087D9B] underline" href="{{ route('owner.bookings.index',['status'=>'all']) }}">View all bookings</a>
                </div>
            @endforelse
            <div class="mt-4">{{ $bookings->links() }}</div>
        </section>
        @if($chosen)
            <aside id="booking-detail" tabindex="-1" class="ib-panel ib-detail" aria-label="Booking details">
                <a href="#booking-list" class="ib-return mb-4 text-sm font-bold text-[#087D9B]">↑ Back to bookings</a>
                @foreach($bookings as $b)
                    @php
                        [$label,$ink,$tint] = $tiles[$b->status] ?? [ucfirst($b->status),'#072237','#eee'];
                        $guest = $b->user?->name ?? 'Guest';
                        $actions = match($b->status) {
                            'pending'=>['refuse'=>'Decline','confirm'=>'Confirm booking'],
                            'confirmed'=>!$b->deposit_paid_at && $b->deposit > 0 ? ['deposit'=>'Record deposit received'] : [],
                            default=>[],
                        };
                    @endphp
                    <section data-panel="{{ $b->id }}" @if($chosen->id !== $b->id) hidden @endif>
                        <div class="ib-line">
                            <h2 class="text-xl font-extrabold tracking-tight">Booking #{{ $b->id }}</h2>
                            <span class="ib-label" style="color:{{ $ink }};background:{{ $tint }}">{{ $label }}</span>
                        </div>
                        <div class="mt-5 flex items-center gap-4">
                            @if($b->user?->photo)
                                <img alt="" class="ib-avatar" src="{{ asset('storage/'.$b->user->photo) }}">
                            @else
                                <span class="ib-avatar">{{ mb_strtoupper(mb_substr($guest,0,1)) }}</span>
                            @endif
                            <div class="min-w-0">
                                <h3 class="text-lg font-extrabold">{{ $guest }}</h3>
                                <a class="text-sm font-semibold text-[#087D9B] hover:underline" href="{{ route('owner.houses.show',$b->house) }}">{{ $b->house->title }}</a>
                            </div>
                        </div>
                        <div class="ib-rule grid grid-cols-2">
                            @foreach(['Check-in'=>$b->start_date,'Check-out'=>$b->end_date] as $key=>$value)
                                <div class="{{ $key==='Check-out' ? 'border-l border-slate-200 pl-4' : 'pr-2' }}">
                                    <p class="text-sm text-slate-600">
                                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="{{ $calendar }}"/></svg> {{ $key }}
                                    </p>
                                    <strong class="mt-1 block">{{ $date($value) }}</strong>
                                </div>
                            @endforeach
                        </div>
                        <p class="mt-4 text-sm font-semibold">{{ $b->nights }} {{ $b->nights==1?'night':'nights' }} · {{ $b->guests }} {{ $b->guests==1?'guest':'guests' }}</p>
                        @if(filled($b->message))
                            <blockquote class="mt-4 max-h-36 overflow-auto whitespace-pre-line rounded-xl bg-slate-50 p-4 text-sm leading-6">“{{ $b->message }}”</blockquote>
                        @endif
                        <dl class="ib-rule space-y-3">
                            <div class="ib-line font-extrabold"><dt>Total</dt><dd>{{ $cash($b->total) }}</dd></div>
                            <div class="ib-line text-sm"><dt>Deposit {{ abs((float)$b->deposit - round((float)$b->total * .3,2)) < .005 ? '(30%)' : '' }}</dt><dd class="font-bold">{{ $cash($b->deposit) }}</dd></div>
                        </dl>
                        @if($b->deposit_paid_at)
                            <p class="mt-3 rounded-xl bg-emerald-50 p-3 text-sm font-bold text-emerald-800">Deposit recorded · {{ $date($b->deposit_paid_at) }}</p>
                        @elseif($b->status==='pending')
                            <p class="mt-3 text-sm font-semibold text-amber-800">Reply within 48 hours · <span data-deadline="{{ $deadline($b) }}">{{ max(0,ceil(($deadline($b)-time())/3600)) }}h left</span></p>
                        @elseif($b->status==='confirmed' && $b->deposit > 0)
                            <p class="mt-3 text-sm text-slate-600">Record only money you have already received.</p>
                        @endif
                        @if($actions)
                            <div class="ib-rule ib-buttons">
                                @foreach($actions as $action=>$caption)
                                    <form method="POST" action="{{ route('owner.bookings.'.$action,$b) }}" class="{{ $action==='refuse' ? '' : 'ib-actions' }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" disabled class="ib-button w-full {{ $action==='refuse' ? 'ib-danger' : 'ib-primary' }}"
                                           data-action="{{ $action }}" data-title="{{ $caption }}"
                                           data-question="{{ $caption }} for {{ $guest }} · #{{ $b->id }}? {{ match($action) {
                                               'refuse'=>'The dates will be released.',
                                               'confirm'=>'The stay will be confirmed at '.$cash($b->total).'.',
                                               'deposit'=>'I have received '.$cash($b->deposit).'. This only records the receipt.',
                                           } }}">{{ $caption }}</button>
                                    </form>
                                @endforeach
                            </div>
                            <noscript>Enable JavaScript to confirm booking actions.</noscript>
                        @endif
                    </section>
                @endforeach
            </aside>
        @endif
    </div>
    <dialog aria-labelledby="ib-dialog-title" aria-describedby="ib-question">
        <h2 class="text-xl font-extrabold" id="ib-dialog-title"></h2>
        <p class="my-5 leading-7" id="ib-question"></p>
        <div class="ib-buttons">
            <button type="button" autofocus class="ib-button" data-cancel>Go back</button>
            <button type="button" class="ib-button ib-primary" data-proceed></button>
        </div>
    </dialog>
</section>
@endsection
