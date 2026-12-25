@include('admin.booking-style')
<header class="da-banner relative isolate overflow-hidden rounded-2xl bg-[#072237] text-white">
    <img src="{{ asset('darrif/admin-coast.webp') }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover">
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#072237] via-[#072237]/60 to-transparent"></div>
    <h1>Bookings</h1>
    <p class="mt-1 font-medium sm:text-lg">Monitor reservations across DarRif.</p>
</header>
@if(session('booking_notice'))
    <div id="ab-toast" role="status" class="flex items-center justify-between gap-3 rounded-xl bg-emerald-50 px-4 py-2 font-bold text-emerald-900">
        <span>✓ {{ session('booking_notice') }}</span>
        <button type="button" class="h-11 w-11 text-xl" aria-label="Dismiss confirmation">×</button>
    </div>
@endif
@if($errors->any())
    <p class="rounded-xl bg-rose-50 p-4 text-rose-900" role="alert">{{ $errors->first() }}</p>
@endif
@php
    $symbols = ['all'=>'bookings','pending'=>'pending','confirmed'=>'confirmed','cancelled'=>'cancelled'];
    $dash = fn($args)=>route('admin.dashboard',$args);
    $ref = fn($id)=>'#DR-'.str_pad((string)$id,4,'0',STR_PAD_LEFT);
    $range = function($item) {
        $start = new DateTimeImmutable($item->start_date);
        $end = new DateTimeImmutable($item->end_date);
        return $start->format($start->format('Y-m')===$end->format('Y-m')?'j':'j M Y').' – '.$end->format('j M Y');
    };
@endphp
<svg width="0" height="0" class="absolute" aria-hidden="true">
    <defs>
        <symbol id="ab-pending" viewBox="0 0 24 24"><path d="M5 3h14M5 21h14M7 3v4l10 10v4M17 3v4L7 17v4M8 7h8M8 18h8"/></symbol>
        <symbol id="ab-confirmed" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></symbol>
        <symbol id="ab-cancelled" viewBox="0 0 24 24"><path d="m5 5 14 14M19 5 5 19"/></symbol>
    </defs>
</svg>
<nav class="da-stats" aria-label="Booking totals" id="ab-stats">
    @foreach($symbols as $key=>$symbol)
        <a class="da-box da-stat" data-status="{{ $key }}" href="{{ $url('bookings',$key) }}#ab-work"
            @if($key===$status) aria-current="true" @endif>
            <span class="da-stat-icon"><svg aria-hidden="true" stroke="currentColor" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><use href="#{{ $key==='all'?'da':'ab' }}-{{ $symbol }}"/></svg></span>
            <span><b>{{ number_format($counts[$key] ?? 0) }}</b>{{ $key==='all'?'Total bookings':$states[$key] }}</span>
        </a>
    @endforeach
</nav>
<div id="ab-work">
    <section class="da-box">
        <div class="da-title"><h2>All bookings</h2><a class="da-link" href="{{ $url('bookings') }}#ab-work">Reset filters</a></div>
        <form id="ab-search" action="{{ route('admin.dashboard') }}#ab-work" method="GET" role="search">
            <input type="hidden" name="section" value="bookings">
            <div class="relative min-w-0">
                <input type="search" aria-label="Search by guest, owner, home or booking number" name="q" maxlength="100" placeholder="Guest, owner, home or ID" value="{{ $q }}">
                <button type="submit" aria-label="Apply filters" class="absolute right-0 top-0 grid h-full w-10 place-items-center">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg>
                </button>
            </div>
            <select name="filter" aria-label="Booking status">
                @foreach($states as $key=>$label)
                    <option value="{{ $key }}" @selected($status===$key)>{{ $label }}</option>
                @endforeach
            </select>
            <details class="ab-dates" @if($from || $until) open @endif>
                <summary><svg aria-hidden="true"><use href="#da-bookings"/></svg>Dates</summary>
                <div class="ab-period">
                    <label>First night<input name="from" type="date" value="{{ $from }}"></label>
                    <label>Last night<input name="until" type="date" value="{{ $until }}"></label>
                    <span class="text-xs font-normal text-slate-600">Includes stays overlapping any selected night.</span>
                    <button type="submit" class="da-link">Apply dates</button>
                </div>
            </details>
        </form>
        <p role="status" id="ab-note" class="sr-only"></p>
        <div id="ab-results" data-total="{{ $rows->total() }}">
            <div class="ab-row ab-head" aria-hidden="true"><span>Home & guest</span><span>Stay dates</span><span>Status</span></div>
            @forelse($rows as $b)
                <a class="ab-row" href="{{ $dash($params+['page'=>$rows->currentPage(),'booking'=>$b->id]) }}#ab-detail"
                   @if($chosen->id===$b->id) aria-current="true" @endif>
                    <span class="ab-name">
                        <img src="{{ $cover($b->cover) }}" alt="" data-fallback="{{ $cover(null) }}">
                        <span class="min-w-0"><b class="block truncate">{{ $b->title ?? 'Removed home' }}</b>
                            <span class="block truncate text-slate-600">{{ $b->guest ?? 'Unknown guest' }}</span>
                            <small class="block font-semibold text-slate-500">{{ $ref($b->id) }}</small>
                        </span>
                    </span>
                    <span class="ab-host">{{ $range($b) }}</span>
                    <span class="ab-pill ab-{{ $b->status }}">{{ ucfirst($b->status) }}</span>
                    <span aria-hidden="true" class="text-xl">›</span>
                </a>
            @empty
                <p class="py-10 text-center text-sm text-slate-600" role="status">{{ $dateError?'Choose a last night on or after the first night.':'No matching bookings. Try changing your filters.' }}</p>
            @endforelse
            <nav aria-label="Booking pages" class="da-title mt-4 text-sm">
                <span>{{ $rows->firstItem() ?? 0 }}–{{ $rows->lastItem() ?? 0 }} of {{ $rows->total() }}</span>
                <div class="ab-pages">
                    @if($rows->previousPageUrl())<a aria-label="Previous page" href="{{ $rows->previousPageUrl() }}">‹</a>@endif
                    @for($i=max(1,$rows->currentPage()-2);$i<=min($rows->lastPage(),max(5,$rows->currentPage()+2));$i++)
                        <a href="{{ $rows->url($i) }}" @if($i===$rows->currentPage()) aria-current="page" @endif>{{ $i }}</a>
                    @endfor
                    @if($rows->nextPageUrl())<a aria-label="Next page" href="{{ $rows->nextPageUrl() }}">›</a>@endif
                </div>
            </nav>
        </div>
    </section>
    <section class="da-box" id="ab-detail" tabindex="-1">
        <div class="da-title mb-3"><h2>Booking details</h2>@if($chosen)<strong>{{ $ref($chosen->id) }}</strong>@endif</div>
        @if($chosen)
            <img src="{{ $cover($chosen->cover) }}" data-fallback="{{ $cover(null) }}" alt="" class="aspect-[3/1] w-full rounded-xl object-cover">
            <div class="da-title mt-2"><h3 class="text-2xl font-extrabold tracking-tight">{{ $chosen->title ?? 'Removed home' }}</h3>
                <span class="ab-pill ab-{{ $chosen->status }}">{{ ucfirst($chosen->status) }}</span>
            </div>
            <p class="flex items-center gap-1 text-sm text-slate-600"><svg aria-hidden="true"><use href="#da-neighborhoods"/></svg>{{ $chosen->area ? $chosen->area.', ' : '' }}Al Hoceima</p>
            <p class="my-3 flex items-center gap-2 text-sm font-semibold"><svg aria-hidden="true"><use href="#da-bookings"/></svg>
                {{ $range($chosen) }} · {{ $chosen->nights }} {{ $chosen->nights==1?'night':'nights' }} · {{ $chosen->guests }} {{ $chosen->guests==1?'guest':'guests' }}
            </p>
            <div class="flex flex-wrap gap-3 border-y border-slate-200 py-4">
                @foreach(['guest'=>'Guest','host'=>'Owner'] as $who=>$label)
                    <div class="flex items-center gap-2 text-sm" style="flex:1 1 145px;min-width:0">
                        <span class="da-face">{{ $initial($chosen->$who) }}@if($chosen->{$who.'_photo'})<img alt="" src="{{ $avatar($chosen->{$who.'_photo'}) }}">@endif</span>
                        <span class="min-w-0"><small class="text-slate-600">{{ $label }}</small><b class="block">{{ $chosen->$who ?? 'Unknown' }}</b></span>
                    </div>
                @endforeach
            </div>
            @if($chosen->message)
                <details class="my-2 text-sm"><summary class="py-2 font-bold text-[#087D9B]">Guest message</summary><p dir="auto" class="whitespace-pre-line">{{ $chosen->message }}</p></details>
            @endif
            <dl class="ab-cost">
                <div><dt>Stay subtotal</dt><dd>{{ $cash($chosen->subtotal) }}</dd></div>
                <div><dt>Cleaning fee</dt><dd>{{ $cash($chosen->cleaning_fee) }}</dd></div>
                @if($chosen->discount>0)<div><dt>Discount</dt><dd>−{{ $cash($chosen->discount) }}</dd></div>@endif
                <div class="border-y border-slate-200 py-3 text-lg font-extrabold"><dt>Total</dt><dd>{{ $cash($chosen->total) }}</dd></div>
                <div><dt>Deposit</dt><dd>{{ $cash($chosen->deposit) }}
                    <span class="ab-pill {{ $chosen->deposit_paid_at?'ab-confirmed':'ab-pending' }}">{{ $chosen->deposit_paid_at?'Paid':($chosen->deposit>0?'Unpaid':'None') }}</span></dd>
                </div>
            </dl>
            @include('components.booking-cancellation',['reservation'=>$chosen])
            @if($canCancel)
                <details data-choice="cancel">
                    <summary class="ab-btn">Cancel booking</summary>
                    <form action="{{ route('admin.bookings.cancel',$chosen->id) }}" method="POST" class="ab-form">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="version" value="{{ $version }}">
                        <h3 class="text-xl font-extrabold">Cancel {{ $ref($chosen->id) }}?</h3>
                        <p class="my-3 font-semibold">{{ $chosen->title }} · {{ $chosen->guest }}</p>
                        <p class="text-sm">{{ $range($chosen) }}. This will release the reserved nights.</p>
                        @if($chosen->deposit_paid_at && $chosen->deposit>0)
                            <p class="my-3 rounded-xl bg-amber-50 p-3 text-sm text-amber-950">Deposit of {{ $cash($chosen->deposit) }} recorded. Cancellation does not issue a refund.</p>
                        @endif
                        <label class="mt-4 block text-sm font-semibold">Reason for the guest and owner
                            <textarea class="mt-2 block w-full rounded-xl border border-slate-300 p-3" name="reason" rows="3" maxlength="600" required></textarea>
                        </label>
                        <label class="my-4 flex items-center gap-2 text-sm"><input type="checkbox" name="confirm" value="1" required> I understand this cannot be undone here.</label>
                        <div class="flex flex-wrap gap-2"><button type="button" hidden data-cancel class="rounded-xl bg-slate-100 px-4 py-3">Keep booking</button><button class="ab-btn" type="submit">Confirm cancellation</button></div>
                    </form>
                </details>
                <dialog aria-label="Cancel booking"></dialog>
            @elseif(in_array($chosen->status,['confirmed','pending'],true))
                <p class="text-sm text-slate-600">Cancellation is available only before check-in day for active requests.</p>
            @endif
            <a href="#ab-work" class="da-link mt-4 inline-block xl:hidden">↑ Back to bookings</a>
        @else
            <p class="da-empty">Select a booking to see the details.</p>
        @endif
    </section>
</div>
