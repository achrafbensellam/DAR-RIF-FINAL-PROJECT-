@extends('layouts.main')
@section('content')
@php
    $gallery = $house->photos->sortBy('position')->filter(fn($photo) => filled($photo->path))->unique('path')->values();
    $count = $gallery->count();
    $live = $house->is_published && $house->is_approved;
    $money = fn($amount) => number_format((float)$amount, 2, '.', ',');
    $icons = [
        'wifi' => 'M2 8q10-9 20 0M5 12q7-6 14 0M8 16q4-4 8 0M12 20h.01',
        'parking' => 'M4 3h16v18H4zM10 17V7h3a3 3 0 1 1 0 6h-3',
        'air conditioning' => 'M12 2v20M3 7l18 10M3 17 21 7M9 4l3 3 3-3M9 20l3-3 3 3M3 11l4-1-1-4m12 12-1-4 4-1',
        'kitchen' => 'M3 3v6q0 3 4 3t4-3V3M7 3v18M20 21V3q-5 3-5 11h5',
        'television' => 'M2 4h20v14H2zM8 21h8',
        'washing machine' => 'M4 2h16v20H4zM4 7h16M7 4.5h1M17 14a5 5 0 1 1-10 0 5 5 0 1 1 10 0',
        'balcony' => 'M2 12h20M4 12v9h16v-9M7 12V4h10v8M9 12v9m6-9v9',
        'sea view' => 'M2 15q2-2 5 0t5 0 5 0 5 0M2 20q2-2 5 0t5 0 5 0 5 0M7 11a5 5 0 0 1 10 0M12 2v1',
        'swimming pool' => 'M2 16q2-2 5 0t5 0 5 0 5 0M2 21q2-2 5 0t5 0 5 0 5 0M6 14V5a2 2 0 0 1 4 0M15 14V5a2 2 0 0 1 4 0M6 8h9M6 12h9',
        'elevator' => 'M3 3h18v18H3zM8 16V8l-3 3m3-3 3 3m5-3v8l-3-3m3 3 3-3',
        'hot water' => 'M12 2Q5 10 5 14a7 7 0 0 0 14 0q0-4-7-12ZM9 14q0 3 3 3',
        'refrigerator' => 'M5 2h14v19H5zM5 10h14M8 6v1m0 6v2',
    ];
    $stats = [
        ['Guests', $house->max_guests, 'M16 21v-2a5 5 0 0 0-5-5H7a5 5 0 0 0-5 5v2 M9 10a4 4 0 1 0 0-8 4 4 0 1 0 0 8 M17 3a4 4 0 0 1 0 7 M18 14q4 1 4 6'],
        ['Rooms', $house->rooms, 'M3 21h18 M6 21V3h12v18 M14 12h.5'],
        ['Beds', $house->beds, 'M2 5v15 M22 20v-8a3 3 0 0 0-3-3h-7v7 M2 16h20 M7 9a2 2 0 1 0 0 4 2 2 0 1 0 0-4'],
        ['Bathrooms', $house->bathrooms, 'M2 12h20 M3 12v2a5 5 0 0 0 5 5h8a5 5 0 0 0 5-5v-2 M5 12V5a3 3 0 0 1 6 0 M9 6h4 M7 19l-1 2 M17 19l1 2'],
    ];
@endphp
<style>
#dr-stay{width:min(92%,1230px);margin:0 auto;padding:30px 0 60px;color:#072237;overflow-wrap:anywhere}
#dr-stay *{box-sizing:border-box}
#dr-stay svg{flex:none;display:inline-block;vertical-align:middle}
#dr-stay .dr-top{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;margin:18px 0 22px}
#dr-stay h1{font-size:clamp(26px,3vw,38px);line-height:1.18;letter-spacing:-.045em;font-weight:800}
#dr-stay h2{font-size:21px;line-height:1.3;letter-spacing:-.03em;font-weight:800}
#dr-stay .dr-grid{display:grid;grid-template-columns:1.95fr 1fr;grid-template-rows:repeat(2,minmax(0,1fr));gap:10px;height:clamp(310px,35vw,440px);border-radius:22px;overflow:hidden}
#dr-stay .dr-grid[data-n="1"]{grid-template-columns:1fr}
#dr-stay .dr-grid[data-n="2"]{grid-template-columns:1fr 1fr}
#dr-stay .dr-grid a{min-width:0;min-height:0;overflow:hidden;position:relative;background:#e2e8f0;cursor:zoom-in}
#dr-stay .dr-grid a:first-child,#dr-stay .dr-grid[data-n="2"] a{grid-row:span 2}
#dr-stay .dr-grid img{display:block;width:100%;height:100%;object-fit:cover}
#dr-stay .dr-grid a:focus-visible{outline:4px solid #25cdf7;outline-offset:-5px}
#dr-stay .dr-count{position:absolute;bottom:14px;right:14px;background:white;color:#072237;padding:9px 14px;border-radius:12px;font-size:13px;font-weight:800;display:flex;align-items:center;gap:8px}
#dr-stay .dr-body{display:grid;grid-template-columns:minmax(0,1fr) minmax(360px,39%);gap:clamp(28px,4vw,60px);align-items:start;margin-top:30px}
#dr-stay .dr-stats{display:grid;grid-template-columns:repeat(4,1fr);border:1px solid #dce6ed;border-radius:18px;background:white;padding:20px 0}
#dr-stay .dr-stat{text-align:center;display:grid;justify-items:center;gap:4px;font-size:13px;color:#475569}
#dr-stay .dr-stat+.dr-stat{border-left:1px solid #dce6ed}
#dr-stay .dr-stat strong{font-size:20px;color:#072237;font-weight:800}
#dr-stay dialog{margin:auto;width:min(94vw,1100px);max-height:94dvh;padding:0;background:#072237;color:white;border:0;border-radius:18px}
#dr-stay dialog::backdrop{background:#031423e8}
#dr-stay dialog button{height:46px;width:46px;font-size:24px;border-radius:50%;background:#ffffff18}
#dr-stay dialog button:hover{background:#087d9b}
#dr-stay dialog button[hidden]{display:none}
#dr-stay dialog img{width:100%;height:68vh;height:68dvh;object-fit:contain;background:#031423}
@media(max-width:820px){
 #dr-stay .dr-body{grid-template-columns:1fr;margin-top:20px;gap:22px}
 #dr-stay .dr-grid{height:clamp(235px,52vw,350px);gap:6px;border-radius:16px}
}
@media(max-width:580px){
 #dr-stay{padding-top:20px}
 #dr-stay .dr-top{margin:14px 0 18px}
 #dr-stay .dr-edit{width:100%}
 #dr-stay .dr-grid{height:78vw;grid-template-columns:1fr 1fr;grid-template-rows:2fr 1fr}
 #dr-stay .dr-grid a:first-child{grid-column:span 2;grid-row:span 1}
 #dr-stay .dr-grid[data-n="1"] a{grid-column:1;grid-row:span 2}
 #dr-stay .dr-grid[data-n="2"]{height:54vw}
 #dr-stay .dr-grid[data-n="2"] a{grid-column:span 1;grid-row:span 2}
 #dr-stay .dr-count{right:7px;bottom:7px;font-size:12px;padding:7px 9px}
 #dr-stay .dr-stat{font-size:11px}
 #dr-stay .dr-stats{padding:14px 0}
}
@media(prefers-reduced-motion:no-preference){
 #dr-stay .dr-grid img{transition:transform .35s}
 #dr-stay .dr-grid a:hover img{transform:scale(1.035)}
}
#dr-stay .dr-grid[data-n="5"],#dr-stay .dr-grid[data-n="6"],#dr-stay .dr-grid[data-n="4"]{grid-template-columns:2.5fr 1fr 1fr}
#dr-stay .dr-grid[data-n="4"] a:last-child{grid-column:span 2}
#dr-stay .dr-grid{height:clamp(290px,29vw,410px);gap:7px;border-radius:17px}
#dr-stay .dr-stats{display:flex;flex-wrap:wrap;gap:12px 26px;border:0;padding:16px 0 23px;background:none}
#dr-stay .dr-stat{display:flex;align-items:center;gap:6px;border:0;font-size:15px;color:#072237;font-weight:600}
#dr-stay .dr-stat+.dr-stat{border:0}
#dr-stay .dr-stat svg{margin-right:2px}
#dr-stay .dr-action{min-height:44px;display:inline-flex;align-items:center;gap:8px;border:1px solid #cdd6dd;border-radius:12px;padding:0 16px;background:white;font-weight:700;font-size:14px}
#dr-stay .dr-action:hover{background:#effcff}
#dr-stay .dr-book{position:sticky;top:100px;background:white;border:1px solid #dbe3e9;box-shadow:0 8px 28px #07223710;border-radius:22px;padding:clamp(18px,2vw,28px);min-width:0}
#dr-stay .dr-fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));border-radius:14px;border:1px solid #99a9b5;overflow:hidden;margin:18px 0}
#dr-stay .dr-fields label{display:block;padding:12px;font-weight:700;font-size:13px;min-width:0}
#dr-stay .dr-fields label:nth-child(2){border-left:1px solid #bcc8d0}
#dr-stay .dr-fields label:last-child{border-top:1px solid #bcc8d0;grid-column:1/-1}
#dr-stay .dr-fields :is(input,select){display:block;width:100%;min-width:0;border:0;min-height:30px;background:white;color:#072237;font-weight:500;font-size:16px;padding:0;margin:2px 0 0}
#dr-stay .dr-fields label:focus-within{box-shadow:inset 0 0 0 2px #087d9b}
#dr-stay .dr-line{display:flex;flex-wrap:wrap;gap:6px 12px;justify-content:space-between;margin-bottom:12px;font-size:14px}
#dr-stay .dr-line :last-child{font-weight:700}
#dr-stay .dr-submit{display:flex;align-items:center;justify-content:center;border-radius:999px;background:#25cdf7;color:#072237;min-height:54px;font-size:17px;font-weight:800;width:100%;margin-top:18px}
#dr-stay .dr-submit[data-sent]:disabled{background:#047857;color:white;gap:9px;cursor:default;opacity:1}
#dr-stay .dr-submit:disabled{background:#e0f6fc;color:#36586e;cursor:not-allowed}
#dr-stay [hidden]{display:none!important}
#dr-stay .dr-top{margin:12px 0 22px}
#dr-stay a:focus-visible,#dr-stay button:focus-visible{outline:3px solid #087d9b;outline-offset:3px}
@media(max-width:820px){
 #dr-stay .dr-book{position:static;grid-row:1}
 #dr-stay .dr-grid{height:42vw}
}
@media(max-width:580px){
 #dr-stay .dr-grid:is([data-n="4"],[data-n="5"],[data-n="6"]){grid-template-columns:1fr 1fr}
 #dr-stay .dr-grid a:nth-child(n+4){display:none}
 #dr-stay .dr-grid{height:75vw}
 #dr-stay .dr-grid[data-n="1"],#dr-stay .dr-grid[data-n="2"]{height:58vw}
 #dr-stay .dr-count{font-size:11px}
 #dr-stay .dr-stat{font-size:14px}
 #dr-stay .dr-stats{display:grid;grid-template-columns:1fr 1fr}
 #dr-stay .dr-top{gap:12px}
}
@media(max-width:400px){
 #dr-stay .dr-fields{grid-template-columns:1fr}
 #dr-stay .dr-fields label:nth-child(2){border-left:0;border-top:1px solid #bcc8d0}
}

@media(min-width:581px){#dr-stay .dr-compact{display:none}}
</style>

<section id="dr-stay" data-stay>
    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-3 text-sm font-semibold">
        <a class="text-[#087D9B] hover:underline" href="{{ route('houses.index') }}">Houses</a>
        <span aria-hidden="true">›</span> Al Hoceima
        @if($house->neighborhood)
            <span aria-hidden="true">›</span>
            <a href="{{ route('houses.index',['neighborhood'=>$house->neighborhood->name]) }}">{{ $house->neighborhood->name }}</a>
        @endif
    </nav>
    <header class="dr-top">
        <div class="min-w-0">
            <h1>{{ $house->title }}</h1>
            <p class="mt-2 flex flex-wrap items-center gap-2 text-sm font-semibold">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#087D9B" stroke-width="2" aria-hidden="true"><path d="M12 22s8-8 8-13a8 8 0 1 0-16 0c0 5 8 13 8 13Z"/><circle cx="12" cy="9" r="3"/></svg>
                {{ $house->neighborhood?->name }} · Al Hoceima
                @if($summary->quantity)
                    <a href="#stay-reviews"><span class="text-amber-500">★</span> {{ number_format($summary->score,2) }} ({{ $summary->quantity }} reviews)</a>
                @else
                    <span class="text-slate-500">· No reviews yet</span>
                @endif
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <button hidden type="button" data-share class="dr-action">
                <svg width="18" height="18" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none" aria-hidden="true"><path d="M4 11v10h16V11M12 15V3m-6 6 6-6 6 6"/></svg><span aria-live="polite">Share</span>
            </button>
            @if($client)
                <form method="post" action="{{ route('houses.favorite',$house) }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="saved" value="{{ $saved ? 0 : 1 }}">
                    <button class="dr-action" aria-pressed="{{ $saved ? 'true' : 'false' }}"><span class="text-xl" aria-hidden="true">{{ $saved ? '♥' : '♡' }}</span>{{ $saved ? 'Saved' : 'Save' }}</button>
                </form>
            @elseif($guest)
                <a class="dr-action" href="{{ route('houses.resume',$house) }}"><span class="text-xl" aria-hidden="true">♡</span> Save</a>
            @endif
        </div>
    </header>
    @if($count)
        <div class="dr-grid" data-n="{{ $count }}">
            @foreach($gallery->take(5) as $photo)
                <a href="{{ asset($photo->path) }}" aria-label="Open photo {{ $loop->iteration }} of {{ $count }}">
                    <img src="{{ asset($photo->path) }}" alt="{{ $house->title }} · {{ $loop->iteration }}">
                    @if($loop->last || ($loop->iteration === 3 && $count > 3))
                        <span class="dr-count {{ $loop->last ? 'dr-final' : 'dr-compact' }}">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M1 1h6v6H1zM9 1h6v6H9zM1 9h6v6H1zM9 9h6v6H9z"/></svg>
                            Show all photos
                        </span>
                    @endif
                </a>
            @endforeach
        </div>
        <dialog aria-label="Home gallery">
            <div class="flex items-center justify-between p-3">
                <strong class="pl-2" aria-live="polite"></strong>
                <form method="dialog"><button aria-label="Close gallery">×</button></form>
            </div>
            <img alt="">
            <div class="flex justify-center gap-4 p-3">
                <button type="button" data-prev aria-label="Previous photo">←</button>
                <button type="button" data-next aria-label="Next photo">→</button>
            </div>
        </dialog>
        <div hidden>
            @foreach($gallery as $photo)
                <span data-full="{{ asset($photo->path) }}"></span>
            @endforeach
        </div>
    @else
        <p class="rounded-2xl bg-slate-100 p-8 text-center">Photos coming soon.</p>
    @endif

    <div class="dr-body">
        <div class="min-w-0">
            <h2>{{ ucfirst($house->type) }} in {{ $house->neighborhood?->name ?? 'Al Hoceima' }}</h2>
            <div class="dr-stats">
                @foreach($stats as [$label,$value,$path])
                    <div class="dr-stat">
                        <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="#087D9B" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $path }}"/></svg>
                        {{ $value }} {{ $value == 1 ? rtrim(strtolower($label),'s') : strtolower($label) }}
                    </div>
                @endforeach
            </div>
            @if($house->user)
                <div class="flex items-center gap-4 border-y border-slate-200 py-5">
                    @if($house->user->photo)
                        <img class="h-14 w-14 rounded-full object-cover" alt="" src="{{ asset('storage/'.$house->user->photo) }}">
                    @else
                        <span class="grid h-14 w-14 shrink-0 place-items-center rounded-full bg-cyan-50 text-xl font-bold text-[#087D9B]">{{ mb_substr($house->user->name,0,1) }}</span>
                    @endif
                    <div>
                        <p class="text-lg font-extrabold">Hosted by {{ explode(' ',trim($house->user->name))[0] }}</p>
                        @if($house->user->created_at)<p class="text-sm text-slate-600">Member since {{ $house->user->created_at->format('Y') }}</p>@endif
                    </div>
                </div>
            @endif
            <h2 class="mt-6">About this home</h2>
            <p class="mt-3 whitespace-pre-line leading-7 text-slate-700">{{ $house->description }}</p>
            <h2 class="mt-6 border-t border-slate-200 pt-6">What this home offers</h2>
            <ul class="mt-5 grid grid-cols-2 gap-4">
                @forelse($house->amenities as $item)
                    <li class="flex items-center gap-3 text-sm font-semibold sm:text-base">
                        <svg width="22" height="22" viewBox="0 0 24 24" stroke="#087D9B" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" fill="none" aria-hidden="true"><path d="{{ $icons[strtolower(trim($item->name))] ?? 'M4 12l5 5L20 6' }}"/></svg>
                        {{ $item->name }}
                    </li>
                @empty
                    <li>No amenities listed.</li>
                @endforelse
            </ul>
            <h2 class="mt-7 border-t border-slate-200 pt-6">Rates & conditions</h2>
            <ul class="mt-3 space-y-2 text-sm leading-6 text-slate-700">
                <li>Standard rate · {{ $money($house->price_per_night) }} MAD / night</li>
                @if($house->summer_price_per_night !== null)
                    <li>July & August · {{ $money($house->summer_price_per_night) }} MAD / night</li>
                @endif
                <li>Save 10% on nightly rates for stays of 7 nights or more.</li>
                @if($house->monthly_price !== null)
                    <li>From 28 nights, {{ $money($house->monthly_price) }} MAD per 30 nights applies instead, prorated by night.</li>
                @endif
                <li>Free cancellation until 14 days before arrival. After that, the deposit is non-refundable.</li>
            </ul>
            <section id="stay-reviews" class="mt-7 scroll-mt-28 border-t border-slate-200 pt-6">
                <h2>Guest reviews ({{ $summary->quantity }})</h2>
                @forelse($reviews as $review)
                    <article class="border-b border-slate-100 py-5">
                        <p class="font-bold">{{ explode(' ',trim($review->author))[0] }} · <span class="text-amber-500">★</span> {{ $review->rating }}/5</p>
                        <p class="mt-2 leading-7">{{ $review->comment }}</p>
                        @if(filled($review->reply ?? $review->replay ?? null))
                            <p class="mt-3 rounded-xl bg-slate-50 p-4"><b>Host reply</b><br>{{ $review->reply ?? $review->replay }}</p>
                        @endif
                    </article>
                @empty
                    <p class="mt-3 text-slate-600">No reviews yet.</p>
                @endforelse
                {{ $reviews->links() }}
            </section>
        </div>
        <aside class="dr-book" aria-label="Booking">
            <p><strong class="text-3xl font-extrabold tracking-tight">{{ rtrim(rtrim($money($house->price_per_night),'0'),'.') }} MAD</strong> / night</p>
            <p class="mt-1 text-sm text-slate-600">Standard rate · Minimum {{ $house->min_nights }} {{ $house->min_nights == 1 ? 'night' : 'nights' }}</p>
            @if($errors->any())
                <p class="mt-3 rounded-lg bg-red-50 p-3 text-sm text-red-800" role="alert">{{ $errors->first() }}</p>
            @endif
            <form data-reserve data-quote="{{ route('houses.quote',$house) }}" data-min="{{ max(1,$house->min_nights) }}" method="POST" action="{{ route('houses.book',$house) }}">
                @csrf
                <input type="hidden" name="quoted_total" value="">
                <div class="dr-fields">
                    <label>Check-in<input required type="date" name="start_date" min="{{ $earliest }}" value="{{ $initial['start_date'] }}"></label>
                    <label>Check-out<input required type="date" name="end_date" min="{{ $earliest }}" value="{{ $initial['end_date'] }}"></label>
                    <label>Guests
                        <select required name="guests">
                            @for($i=1;$i<=$house->max_guests;$i++)
                                <option value="{{ $i }}" @selected($initial['guests']==$i)>{{ $i }} {{ $i===1 ? 'guest' : 'guests' }}</option>
                            @endfor
                        </select>
                    </label>
                </div>
                <p data-feedback role="status" class="mb-3 text-sm font-semibold">Choose dates to check availability.</p>
                <div data-price hidden aria-live="polite"></div>
                @if($client)
                    <details class="mt-3 text-sm">
                        <summary class="cursor-pointer py-2 font-semibold">Add a message to the host (optional)</summary>
                        <textarea class="w-full rounded-xl border-slate-300" name="message" aria-label="Message to host" rows="3" maxlength="1000">{{ old('message') }}</textarea>
                    </details>
                    <button class="dr-submit" type="submit" disabled @if(session('stay_success')) data-sent @endif>
                        @if(session('stay_success'))
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>
                            Request sent
                        @else
                            Request to book →
                        @endif
                    </button>
                    <p data-booking-note class="mt-3 text-center text-sm text-slate-600">{{ session('stay_success') ? 'The host has 48 hours to respond. No payment was taken.' : 'You won’t be charged yet.' }}</p>
                @elseif($guest)
                    <a class="dr-submit" data-resume href="{{ route('houses.resume',$house) }}">Log in to book →</a>
                @else
                    <p class="mt-4 text-sm">Booking is available to active client accounts only.</p>
                @endif
                <noscript>Enable JavaScript to check dates and request a booking.</noscript>
            </form>
        </aside>
    </div>

</section>
@endsection
