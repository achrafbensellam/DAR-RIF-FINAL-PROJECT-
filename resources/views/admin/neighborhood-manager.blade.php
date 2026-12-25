@include('admin.neighborhood-style')
@php
    $km = fn($row) => $row->beach_distance_km === null ? '—' : number_format($row->beach_distance_km,1).' km';
@endphp
<svg class="absolute" width="0" height="0" aria-hidden="true">
    <symbol id="an-wave" viewBox="0 0 24 24"><path d="M2 10q5-6 10-1t10-1M2 16q5-6 10-1t10-1" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></symbol>
</svg>
<header id="an-banner" class="da-banner relative isolate overflow-hidden rounded-2xl bg-[#072237] text-white">
    <img src="{{ asset('darrif/admin-coast.webp') }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover">
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#072237] via-[#072237]/60 to-transparent"></div>
    <div class="min-w-0">
        <h1>Neighborhoods</h1>
        <p class="mt-1 font-medium sm:text-lg">Manage areas and beach distances.</p>
    </div>
    @include('admin.neighborhood-form',['record'=>null])
</header>
@if(session('area_notice'))
    <div id="an-toast" role="status" class="flex items-center justify-between gap-3 rounded-xl bg-emerald-50 px-4 py-2 font-bold text-emerald-900">
        <span>✓ {{ session('area_notice') }}</span>
        <button type="button" class="h-11 w-11 text-xl" aria-label="Dismiss confirmation">×</button>
    </div>
@endif
@if($errors->any())
    <p class="rounded-xl bg-rose-50 p-4 text-rose-900" role="alert">{{ $errors->first() }}</p>
@endif
<div id="an-work">
    <section class="da-box">
        <div class="da-title"><h2>All neighborhoods <span id="an-count" class="da-count">{{ $rows->total() }}</span></h2></div>
        <form id="an-search" method="GET" action="{{ route('admin.dashboard') }}#an-work" role="search">
            <input name="section" type="hidden" value="neighborhoods">
            <div class="relative min-w-0">
                <input name="q" type="search" aria-label="Search neighborhoods" value="{{ $q }}" maxlength="100" placeholder="Search neighborhoods">
                <button type="submit" aria-label="Search" class="absolute right-0 top-0 grid h-full w-10 place-items-center">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg>
                </button>
            </div>
            <select name="sort" aria-label="Sort neighborhoods">
                @foreach($sorts as $key=>$label)
                    <option value="{{ $key }}" @selected($key===$sort)>{{ $label }}</option>
                @endforeach
            </select>
        </form>
        <p id="an-note" class="sr-only" role="status"></p>
        <div id="an-results" data-total="{{ $rows->total() }}">
            @if($q!=='')
                <a class="da-link mb-3 inline-block" href="{{ $url('neighborhoods') }}#an-work">Clear search ×</a>
            @endif
            <div class="an-row an-head" aria-hidden="true"><span>Neighborhood</span><span>Beach distance</span><span>Houses</span></div>
            @forelse($rows as $area)
                <a class="an-row" href="{{ route('admin.dashboard',$params+['page'=>$rows->currentPage(),'area'=>$area->id]) }}#an-detail"
                    @if($area->id===$chosen->id) aria-current="true" @endif>
                    <span class="an-name"><img src="{{ $area->image }}" data-fallback="{{ asset('darrif/admin-coast.webp') }}" alt=""><b>{{ $area->name }}</b></span>
                    <span class="an-metric"><svg aria-hidden="true"><use href="#an-wave"/></svg>{{ $km($area) }}</span>
                    <span>{{ $area->homes }}<span class="an-mobile"> {{ $area->homes==1?'house':'houses' }}</span></span>
                    <span aria-hidden="true" class="text-xl">›</span>
                </a>
            @empty
                <p class="py-10 text-center text-sm text-slate-600">{{ $q!==''?'No matches. Try another neighborhood.':'Add the first neighborhood to get started.' }}</p>
            @endforelse
            <nav aria-label="Neighborhood pages" class="da-title mt-4 text-sm">
                <span>{{ $rows->firstItem() ?? 0 }}–{{ $rows->lastItem() ?? 0 }} of {{ $rows->total() }}</span>
                <div class="an-pages">
                    @if($rows->previousPageUrl())<a aria-label="Previous page" href="{{ $rows->previousPageUrl() }}">‹</a>@endif
                    @for($i=max(1,$rows->currentPage()-2);$i<=min($rows->lastPage(),max(5,$rows->currentPage()+2));$i++)
                        <a href="{{ $rows->url($i) }}" @if($i===$rows->currentPage()) aria-current="page" @endif>{{ $i }}</a>
                    @endfor
                    @if($rows->nextPageUrl())<a aria-label="Next page" href="{{ $rows->nextPageUrl() }}">›</a>@endif
                </div>
            </nav>
        </div>
    </section>
    <section class="da-box" id="an-detail" tabindex="-1">
        <h2 class="mb-4">Neighborhood details</h2>
        @if($chosen)
            <img class="aspect-[2.25/1] w-full rounded-xl object-cover" src="{{ $chosen->image }}" data-fallback="{{ asset('darrif/admin-coast.webp') }}" alt="">
            @unless($chosen->hasImage)<small class="text-slate-500">Placeholder photo</small>@endunless
            <h3 class="mt-3 text-2xl font-extrabold tracking-tight">{{ $chosen->name }}</h3>
            <p class="mt-1 flex items-center gap-1 text-sm text-slate-600"><svg aria-hidden="true"><use href="#da-neighborhoods"/></svg>Al Hoceima, Morocco</p>
            <div class="my-4 flex flex-wrap gap-4 border-b border-slate-200 pb-4 text-sm font-semibold">
                <span class="an-metric"><svg aria-hidden="true"><use href="#an-wave"/></svg>{{ $km($chosen) }} to beach</span>
                <span class="an-metric"><svg aria-hidden="true"><use href="#da-houses"/></svg>{{ $chosen->homes }} {{ $chosen->homes==1?'house':'houses' }}</span>
            </div>
            <h3 class="text-lg font-extrabold">Description</h3>
            <p dir="auto" class="mt-2 whitespace-pre-line leading-relaxed text-slate-700">{{ $chosen->description ?: 'No description yet.' }}</p>
            @if($chosen->homes)
                <a class="da-link mt-3 inline-block" href="{{ route('admin.dashboard',['section'=>'houses','area'=>$chosen->id]) }}#ah-work">View {{ $chosen->homes }} {{ $chosen->homes==1?'house':'houses' }} →</a>
            @endif
            <div class="an-actions">
                @include('admin.neighborhood-form',['record'=>$chosen])
                @if($chosen->homes)
                    <button type="button" class="an-secondary" disabled aria-describedby="an-locked">Delete</button>
                @else
                    <details class="an-popup">
                        <summary class="an-danger">Delete</summary>
                        <form class="an-form" method="POST" action="{{ route('admin.neighborhoods.destroy',$chosen->id) }}">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="version" value="{{ $version }}">
                            <input type="hidden" name="page" value="{{ $rows->currentPage() }}">
                            <input type="hidden" name="q" value="{{ $q }}">
                            <input type="hidden" name="sort" value="{{ $sort }}">
                            <h2>Delete {{ $chosen->name }}?</h2>
                            <p class="mt-3 text-sm">This will permanently remove this neighborhood and its uploaded cover photo.</p>
                            <label class="flex items-center gap-2"><input type="checkbox" name="confirm" value="1" required> I understand this cannot be undone.</label>
                            <div class="an-actions">
                                <button hidden type="button" data-cancel class="an-secondary">Cancel</button>
                                <button class="an-danger" type="submit">Delete neighborhood</button>
                            </div>
                        </form>
                    </details>
                @endif
            </div>
            @if($chosen->homes)
                <p id="an-locked" class="mt-4 flex items-start gap-2 text-sm text-slate-600">
                    <svg width="17" height="17" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="1.7" aria-hidden="true"><rect x="4" y="10" width="16" height="12" rx="2"/><path d="M7 10V7a5 5 0 0 1 10 0v3"/></svg>
                    Move {{ $chosen->homes==1?'the linked house':'all '.$chosen->homes.' houses' }} before deleting this neighborhood.
                </p>
            @endif
            <a href="#an-work" class="da-link mt-4 inline-block xl:hidden">↑ Back to neighborhoods</a>
        @else
            <p class="da-empty">Select a neighborhood to view its details.</p>
        @endif
    </section>
</div>
<dialog id="an-modal" aria-label="Manage neighborhood"></dialog>
