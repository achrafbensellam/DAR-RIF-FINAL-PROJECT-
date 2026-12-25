@include('admin.house-style')
<header class="da-banner relative isolate overflow-hidden rounded-2xl bg-[#072237] text-white">
    <img src="{{ asset('darrif/admin-coast.webp') }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover">
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#072237] via-[#072237]/60 to-transparent"></div>
    <h1>Houses</h1>
    <p class="mt-1 font-medium sm:text-lg">Review listings and manage visibility.</p>
</header>
@if(session('house_notice'))
    <p class="rounded-xl bg-emerald-50 p-4 font-bold text-emerald-900" role="status">{{ session('house_notice') }}</p>
@endif
@if($errors->any())
    <p class="rounded-xl bg-rose-50 p-4 text-rose-900" role="alert">{{ $errors->first() }}</p>
@endif
@php
    $symbols = ['all'=>'houses','live'=>'owners','pending'=>'bookings','draft'=>'amenities'];
    $badge = ['live'=>'Published','pending'=>'In review','draft'=>'Draft'];
    $dash = fn($args)=>route('admin.dashboard',$args);
@endphp
<nav class="da-stats" aria-label="Filter houses" id="ah-stats">
    @foreach($labels as $key=>$label)
        <a class="da-box da-stat" data-status="{{ $key }}" href="{{ $url('houses',$key) }}#ah-work"
           @if($key===$status) aria-current="true" @endif>
            <span class="da-stat-icon"><svg aria-hidden="true"><use href="#da-{{ $symbols[$key] }}"/></svg></span>
            <span><b>{{ $counts[$key] }}</b>{{ $label }}</span>
        </a>
    @endforeach
</nav>
<div id="ah-work">
    <section class="da-box">
        <div class="da-title"><h2>House listings</h2><a class="da-link" href="{{ $url('houses') }}#ah-work">Reset filters</a></div>
        <form action="{{ route('admin.dashboard') }}#ah-work" method="GET" id="ah-search" role="search">
            <input type="hidden" name="section" value="houses">
            <div class="relative min-w-0">
                <input type="search" aria-label="Search house or owner" name="q" maxlength="100" placeholder="Search house or owner" value="{{ $q }}">
                <button type="submit" aria-label="Apply filters" class="absolute right-0 top-0 grid h-full w-10 place-items-center">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg>
                </button>
            </div>
            <select name="filter" aria-label="Listing status">
                @foreach($labels as $key=>$label)
                    <option value="{{ $key }}" @selected($status===$key)>{{ $key==='all'?'All statuses':$label }}</option>
                @endforeach
            </select>
            <select name="area" aria-label="Neighborhood">
                <option value="">All areas</option>
                @foreach($areas as $id=>$name)
                    <option value="{{ $id }}" @selected($area==$id)>{{ $name }}</option>
                @endforeach
            </select>
        </form>
        <p role="status" id="ah-note" class="sr-only"></p>
        <div id="ah-results" data-total="{{ $homes->total() }}">
            <div class="ah-row ah-head" aria-hidden="true"><span>House</span><span>Owner</span><span>Status</span></div>
            @forelse($homes as $h)
                <a class="ah-row" href="{{ $dash($params+['page'=>$homes->currentPage(),'house'=>$h->id]) }}#ah-detail"
                    @if($chosen->id===$h->id) aria-current="true" @endif>
                    <span class="ah-name">
                        <img alt="" src="{{ $cover($h->cover) }}" data-fallback="{{ $cover(null) }}">
                        <span class="min-w-0"><b class="block truncate">{{ $h->title }}</b><span class="block truncate text-slate-600">{{ $h->area }}</span></span>
                    </span>
                    <span class="ah-host truncate">{{ $h->name }}</span>
                    <span class="ah-pill ah-{{ $h->state }}">{{ $badge[$h->state] }}</span>
                    <span aria-hidden="true" class="text-xl">›</span>
                </a>
            @empty
                <div class="py-12 text-center"><strong>No matching homes</strong><p class="mt-1 text-sm text-slate-600">Try another name, status or neighborhood.</p></div>
            @endforelse
            <nav aria-label="House pages" class="da-title mt-4 text-sm">
                <span>{{ $homes->firstItem() ?? 0 }}–{{ $homes->lastItem() ?? 0 }} of {{ $homes->total() }}</span>
                <div class="ah-pages">
                    @if($homes->previousPageUrl())<a aria-label="Previous page" href="{{ $homes->previousPageUrl() }}">‹</a>@endif
                    @for($i=max(1,$homes->currentPage()-2);$i<=min($homes->lastPage(),$homes->currentPage()+2);$i++)
                        <a href="{{ $homes->url($i) }}" @if($i===$homes->currentPage()) aria-current="page" @endif>{{ $i }}</a>
                    @endfor
                    @if($homes->nextPageUrl())<a aria-label="Next page" href="{{ $homes->nextPageUrl() }}">›</a>@endif
                </div>
            </nav>
        </div>
    </section>
    <section class="da-box" id="ah-detail" tabindex="-1">
        <div class="da-title mb-3">
            <h2>Listing details</h2>
            @if($chosen)
                <a href="{{ route('owner.houses.show',$chosen->id) }}" target="_blank" rel="noopener" class="da-link" aria-label="Open full listing in new tab"><svg aria-hidden="true"><use href="#da-external"/></svg></a>
            @endif
        </div>
        @if($chosen)
            <img id="ah-photo" src="{{ $cover($chosen->cover) }}" alt="{{ $home->title }}" data-fallback="{{ $cover(null) }}" class="aspect-[2/1] w-full rounded-xl object-cover">
            @if($photos->count()>1)
                <div class="mt-2 flex flex-wrap gap-2">
                    @foreach($photos as $photo)
                        <a data-thumb href="{{ $cover($photo->path) }}" aria-label="Photo {{ $loop->iteration }}" aria-current="{{ $loop->first?'true':'false' }}"><img class="h-11 w-16 rounded-lg object-cover" src="{{ $cover($photo->path) }}" alt=""></a>
                    @endforeach
                </div>
            @endif
            <div class="da-title mt-3"><h3 class="text-2xl font-extrabold tracking-tight">{{ $home->title }}</h3><span class="ah-pill ah-{{ $chosen->state }}">{{ $badge[$chosen->state] }}</span></div>
            <p class="flex items-center gap-1 text-sm text-slate-600"><svg aria-hidden="true"><use href="#da-neighborhoods"/></svg>{{ $chosen->area }}, Al Hoceima</p>
            <p class="my-3 text-xl font-extrabold">{{ $cash($home->price_per_night) }} <span class="text-sm font-semibold">/ night</span></p>
            <div class="flex flex-wrap gap-4 text-sm font-semibold">
                <span class="flex items-center gap-1"><svg aria-hidden="true"><use href="#da-users"/></svg>{{ $home->max_guests }} guests</span>
                <span class="flex items-center gap-1"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M2 20V4m0 13h20v3m0-3v-5q0-3-3-3h-8v6M2 14h20"/><circle cx="6" cy="10" r="2"/></svg>{{ $home->beds }} beds</span>
                <span class="flex items-center gap-1"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M2 11h20l-2 7H5zM5 11V5q2-5 6 0M6 18v3m12-3v3"/></svg>{{ $home->bathrooms }} baths</span>
            </div>
            <details class="my-3 text-sm">
                <summary class="cursor-pointer py-2 font-bold text-[#087D9B]">Description, rates & amenities</summary>
                <p class="font-semibold">{{ $home->type }} · {{ $home->address }} · {{ $home->rooms }} rooms</p>
                <p class="my-3 whitespace-pre-line">{{ $home->description }}</p>
                <p>{{ $features->pluck('name')->implode(' · ') ?: 'No amenities listed' }}</p>
                <p class="mt-3">Minimum nights {{ $home->min_nights }} · Cleaning {{ $cash($home->cleaning_fee) }}</p>
                @if($home->summer_price_per_night!==null)<p>Summer {{ $cash($home->summer_price_per_night) }} / night</p>@endif
                @if($home->monthly_price!==null)<p>Monthly {{ $cash($home->monthly_price) }}</p>@endif
            </details>
            <div class="flex items-center gap-3 border-t border-slate-200 py-4">
                <span class="da-face">{{ $initial($chosen->name) }}@if($chosen->photo)<img src="{{ $avatar($chosen->photo) }}" alt="">@endif</span>
                <strong>{{ $chosen->name }}</strong>
            </div>
            @if($chosen->state==='draft')
                <p class="rounded-xl bg-slate-100 p-4 text-sm">Draft · Waiting for the owner to submit.</p>
                @include('owner.houses.moderation',['house'=>$home])
            @else
                @php
                    $eligible = $chosen->role==='owner' && $chosen->verified && !$chosen->is_blocked;
                    $choices = $chosen->state==='live' ? ['unpublish'=>'Unpublish'] : ['reject'=>'Reject','approve'=>'Approve listing'];
                @endphp
                @if(!$eligible && $chosen->state==='pending')
                    <p class="mb-3 text-sm text-amber-900">Approval requires an active, verified owner.</p>
                @endif
                <div class="ah-actions">
                    @foreach($choices as $decision=>$caption)
                        @if($decision!=='approve' || $eligible)
                            <details data-choice="{{ $decision }}">
                                <summary class="ah-btn">{{ $decision==='approve'?'✓ ':'' }}{{ $caption }}</summary>
                                <form class="ah-form" action="{{ route('admin.houses.moderate',$home->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="decision" value="{{ $decision }}">
                                    <input type="hidden" name="version" value="{{ $version }}">
                                    <h3 class="text-xl font-extrabold">{{ $decision === 'reject' ? 'Reject this listing' : $caption }}?</h3>
                                    <div class="my-4 flex items-center gap-3 rounded-xl border border-slate-200 p-2">
                                        <img width="84" height="64" class="h-16 w-20 rounded-lg object-cover" alt="" src="{{ $cover($chosen->cover) }}">
                                        <div><strong>{{ $home->title }}</strong><p class="text-sm text-slate-600">{{ $chosen->area }}, Al Hoceima</p></div>
                                    </div>
                                    @if($decision!=='approve')
                                        <p class="mb-3 text-sm">This home will return to drafts. Existing bookings stay unchanged.</p>
                                        <label class="block text-sm font-semibold">Reason for the owner
                                            <textarea class="mt-2 block w-full rounded-xl border border-slate-300 p-3" placeholder="Explain what needs to change" rows="3" required maxlength="600" name="reason"></textarea>
                                        </label>
                                    @else
                                        <p>This makes the home visible to guests.</p>
                                    @endif
                                    <label class="my-4 flex items-center gap-2 text-sm"><input type="checkbox" name="confirm" value="1" required> I reviewed this listing.</label>
                                    <div class="flex flex-wrap gap-2"><button type="button" hidden data-cancel class="rounded-xl bg-slate-100 px-4 py-3">Cancel</button><button type="submit" class="ah-btn">{{ $caption }}</button></div>
                                </form>
                            </details>
                        @endif
                    @endforeach
                </div>
                <dialog aria-label="Confirm listing decision"></dialog>
            @endif
            <a href="#ah-work" class="da-link mt-4 inline-block xl:hidden">↑ Back to listings</a>
        @else
            <p class="da-empty">Select a house to review its details.</p>
        @endif
    </section>
</div>
