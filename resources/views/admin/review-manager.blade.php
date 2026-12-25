@include('admin.review-style')
<header class="da-banner relative isolate overflow-hidden rounded-2xl bg-[#072237] text-white">
    <img src="{{ asset('darrif/admin-coast.webp') }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover">
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#072237] via-[#072237]/60 to-transparent"></div>
    <h1>Reviews</h1>
    <p class="mt-1 font-medium sm:text-lg">Manage guest feedback and host replies.</p>
</header>
@if(session('review_notice'))
    <div id="ar-toast" role="status" class="flex items-center justify-between gap-3 rounded-xl bg-emerald-50 px-4 py-2 font-bold text-emerald-900">
        <span>✓ {{ session('review_notice') }}</span>
        <button type="button" class="h-11 w-11 text-xl" aria-label="Dismiss confirmation">×</button>
    </div>
@endif
@if($errors->any())
    <p class="rounded-xl bg-rose-50 p-4 text-rose-900" role="alert">{{ $errors->first() }}</p>
@endif
@php
    $tiles = [
        ['Total reviews',$metrics->amount,'all','M3 4h18v13H9l-6 4ZM8 10h8'],
        ['Average rating',$metrics->amount ? number_format($metrics->average,1).' / 5' : '—','avg','M12 2l3 6.4 7 .9-5 4.9 1.3 7L12 18l-6.3 3.2L7 14.2 2 9.3l7-.9Z'],
        ['With reply',$metrics->answered,'yes','M10 5 3 12l7 7M3 12h10q8 0 8 8'],
        ['Awaiting reply',$metrics->amount-$metrics->answered,'no','M21 11a9 9 0 0 1-13 8l-5 2 1-6a9 9 0 1 1 17-4ZM8 11h.1M12 11h.1M16 11h.1'],
    ];
@endphp
<div class="da-stats" id="ar-stats">
    @foreach($tiles as [$label,$amount,$key,$path])
        <a class="da-box da-stat" data-status="{{ $key }}"
            href="{{ route('admin.dashboard',['section'=>'reviews','reply'=>$key==='avg'?'all':$key]) }}{{ $key==='avg'?'#ar-rating':'#ar-work' }}"
            @if($key===$reply) aria-current="true" @endif>
            <span class="da-stat-icon"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $path }}"/></svg></span>
            <span><b>{{ $amount }}</b>{{ $label }}</span>
        </a>
    @endforeach
</div>
<div id="ar-work">
    <section class="da-box">
        <div class="da-title"><h2>All reviews</h2><a class="da-link" href="{{ $url('reviews') }}#ar-work">Reset filters</a></div>
        <form id="ar-search" method="GET" action="{{ route('admin.dashboard') }}#ar-work" role="search">
            <input name="section" type="hidden" value="reviews">
            <div class="relative min-w-0">
                <input name="q" type="search" aria-label="Search guest, owner or home" value="{{ $q }}" maxlength="100" placeholder="Search guest or home">
                <button type="submit" aria-label="Apply filters" class="absolute right-0 top-0 grid h-full w-10 place-items-center">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg>
                </button>
            </div>
            <select name="rating" id="ar-rating" aria-label="Rating">
                <option value="0">All ratings</option>
                @for($i=5;$i>=1;$i--)
                    <option value="{{ $i }}" @selected($rating===$i)>{{ $i }} {{ $i===1?'star':'stars' }}</option>
                @endfor
            </select>
            <select name="reply" aria-label="Host reply">
                @foreach(['all'=>'All replies','yes'=>'Replied','no'=>'No reply'] as $key=>$label)
                    <option value="{{ $key }}" @selected($key===$reply)>{{ $label }}</option>
                @endforeach
            </select>
        </form>
        <p id="ar-note" class="sr-only" role="status"></p>
        <div id="ar-results" data-total="{{ $rows->total() }}">
            <div class="ar-row ar-head" aria-hidden="true"><span>Home & guest</span><span>Rating</span><span>Host reply</span></div>
            @forelse($rows as $r)
                <a class="ar-row" href="{{ route('admin.dashboard',$params+['page'=>$rows->currentPage(),'review'=>$r->id]) }}#ar-detail"
                    @if($r->id===$chosen->id) aria-current="true" @endif>
                    <span class="ar-name">
                        <img alt="" src="{{ $cover($r->cover) }}" data-fallback="{{ $cover(null) }}">
                        <span class="min-w-0"><b class="block truncate">{{ $r->title ?? 'No linked home' }}</b>
                        <span class="block truncate text-slate-600">{{ $r->guest ?? 'Former guest' }}</span></span>
                    </span>
                    @include('admin.review-stars',['score'=>$r->rating])
                    @if(trim((string)$r->host_reply)!=='')
                        <span class="ar-pill ar-live">Replied</span>
                    @else
                        <span class="ar-pill ar-draft">No reply</span>
                    @endif
                    <span aria-hidden="true" class="text-xl">›</span>
                </a>
            @empty
                <p class="py-10 text-center text-sm text-slate-600">No reviews found. Try another name or reset the filters.</p>
            @endforelse
            <nav aria-label="Review pages" class="da-title mt-4 text-sm">
                <span>{{ $rows->firstItem() ?? 0 }}–{{ $rows->lastItem() ?? 0 }} of {{ $rows->total() }}</span>
                <div class="ar-pages">
                    @if($rows->previousPageUrl())<a aria-label="Previous page" href="{{ $rows->previousPageUrl() }}">‹</a>@endif
                    @for($i=max(1,$rows->currentPage()-2);$i<=min($rows->lastPage(),max(5,$rows->currentPage()+2));$i++)
                        <a href="{{ $rows->url($i) }}" @if($i===$rows->currentPage()) aria-current="page" @endif>{{ $i }}</a>
                    @endfor
                    @if($rows->nextPageUrl())<a aria-label="Next page" href="{{ $rows->nextPageUrl() }}">›</a>@endif
                </div>
            </nav>
        </div>
    </section>
    <section class="da-box" id="ar-detail" tabindex="-1">
        <div class="da-title mb-3"><h2>Review details</h2>
            @if($chosen && $chosen->home_id)
                <a class="da-link" aria-label="Open house in a new tab" href="{{ route('owner.houses.show',$chosen->home_id) }}" target="_blank" rel="noopener"><svg aria-hidden="true"><use href="#da-external"/></svg></a>
            @endif
        </div>
        @if($chosen)
            @if($chosen->home_id)
                <img src="{{ $cover($chosen->cover) }}" data-fallback="{{ $cover(null) }}" alt="" class="aspect-[3/1] w-full rounded-xl object-cover">
            @endif
            <h3 class="mt-3 text-2xl font-extrabold tracking-tight">{{ $chosen->title ?? 'No linked home' }}</h3>
            @if($chosen->area)
                <p class="mt-1 flex items-center gap-1 text-sm text-slate-600"><svg aria-hidden="true"><use href="#da-neighborhoods"/></svg>{{ $chosen->area }}, Al Hoceima</p>
            @endif
            <div class="ar-person my-5">
                <span class="da-face">{{ $initial($chosen->guest) }}@if($chosen->guest_photo)<img alt="" src="{{ $avatar($chosen->guest_photo) }}">@endif</span>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <strong>{{ $chosen->guest ?? 'Former guest' }}</strong>
                        @include('admin.review-stars',['score'=>$chosen->rating])
                        @if($chosen->created_at)
                            <time class="text-sm text-slate-600 sm:ml-auto" datetime="{{ substr($chosen->created_at,0,10) }}">{{ (new DateTimeImmutable($chosen->created_at))->format('j M Y') }}</time>
                        @endif
                    </div>
                    <p dir="auto" class="ar-text">{{ $chosen->comment }}</p>
                </div>
            </div>
            @if(trim((string)$chosen->host_reply)!=='')
                <div class="ar-person rounded-xl border-l-4 border-[#25CDF7] bg-cyan-50 p-4">
                    <span class="da-face">{{ $initial($chosen->host) }}@if($chosen->host_photo)<img alt="" src="{{ $avatar($chosen->host_photo) }}">@endif</span>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2"><strong>{{ $chosen->host ?? 'Host' }}</strong>
                            <span class="text-sm font-bold text-[#087D9B]">Host reply</span></div>
                        <p dir="auto" class="ar-text">{{ $chosen->host_reply }}</p>
                    </div>
                </div>
            @else
                <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-600">{{ $chosen->host ?? 'Host' }} · No reply yet</p>
            @endif
            <details data-choice="delete" class="mt-5">
                <summary class="ar-btn gap-2"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"><path d="M3 6h18M9 6V3h6v3M6 6l1 15h10l1-15M10 10v7m4-7v7"/></svg>Delete review</summary>
                <form class="ar-form" method="POST" action="{{ route('admin.reviews.destroy',$chosen->id) }}">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="version" value="{{ $version }}">
                    @foreach(['q','rating','reply'] as $field)
                        <input type="hidden" name="{{ $field }}" value="{{ $params[$field] }}">
                    @endforeach
                    <input type="hidden" name="page" value="{{ $rows->currentPage() }}">
                    <h3 class="text-xl font-extrabold">Delete review #{{ $chosen->id }}?</h3>
                    <p class="my-3 font-semibold">{{ $chosen->guest ?? 'Former guest' }} · {{ $chosen->title ?? 'No linked home' }}</p>
                    <p class="text-sm">This permanently removes the rating, the guest comment and any host reply. The booking stays in your records.</p>
                    <label class="my-5 flex items-center gap-3 text-sm"><input type="checkbox" name="confirm" value="1" required> I understand this cannot be undone.</label>
                    <div class="flex flex-wrap gap-3">
                        <button type="button" hidden data-cancel class="rounded-xl bg-slate-100 px-4 py-3 font-bold">Keep review</button>
                        <button type="submit" class="ar-btn">Delete review</button>
                    </div>
                </form>
            </details>
            <dialog aria-label="Confirm review deletion"></dialog>
            <a href="#ar-work" class="da-link mt-4 inline-block xl:hidden">↑ Back to reviews</a>
        @else
            <p class="da-empty">Select a review to see the conversation.</p>
        @endif
    </section>
</div>
