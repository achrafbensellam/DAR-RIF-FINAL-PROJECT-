@include('admin.amenity-style')
<svg class="absolute" width="0" height="0" aria-hidden="true">
    @foreach($icons as $slug=>[$label,$path])
        <symbol id="am-i-{{ $slug }}" viewBox="0 0 24 24">
            <path d="{{ $path }}" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        </symbol>
    @endforeach
</svg>
<header id="am-banner" class="da-banner relative isolate overflow-hidden rounded-2xl bg-[#072237] text-white">
    <img src="{{ asset('darrif/admin-coast.webp') }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover">
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#072237] via-[#072237]/60 to-transparent"></div>
    <div class="min-w-0">
        <h1>Amenities</h1>
        <p class="mt-1 font-medium sm:text-lg">Manage the features guests can find in each home.</p>
    </div>
    @include('admin.amenity-form',['record'=>null])
</header>
@if(session('amenity_notice'))
    <div id="am-toast" role="status" class="flex items-center justify-between gap-3 rounded-xl bg-emerald-50 px-4 py-2 font-bold text-emerald-900">
        <span>✓ {{ session('amenity_notice') }}</span>
        <button type="button" class="h-11 w-11 text-xl" aria-label="Dismiss confirmation">×</button>
    </div>
@endif
@if($errors->any())
    <p class="rounded-xl bg-rose-50 p-4 text-rose-900" role="alert">{{ $errors->first() }}</p>
@endif
<div id="am-work">
    <section class="da-box">
        <div class="da-title"><h2>All amenities <span id="am-count" class="da-count">{{ $rows->total() }}</span></h2></div>
        <form id="am-search" method="GET" action="{{ route('admin.dashboard') }}#am-work" role="search">
            <input name="section" type="hidden" value="amenities">
            <div class="relative min-w-0">
                <input name="q" type="search" aria-label="Search amenities" value="{{ $q }}" maxlength="100" placeholder="Search amenities">
                <button type="submit" aria-label="Search" class="absolute right-0 top-0 grid h-full w-10 place-items-center">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg>
                </button>
            </div>
            <select name="sort" aria-label="Sort amenities">
                @foreach($sorts as $key=>$label)
                    <option value="{{ $key }}" @selected($key===$sort)>{{ $label }}</option>
                @endforeach
            </select>
        </form>
        <p id="am-note" class="sr-only" role="status"></p>
        <div id="am-results" data-total="{{ $rows->total() }}">
            @if($q!=='')
                <a class="da-link mb-3 inline-block" href="{{ $url('amenities') }}#am-work">Clear search ×</a>
            @endif
            <div class="am-row am-head" aria-hidden="true"><span>Amenity</span><span>Houses</span></div>
            @forelse($rows as $area)
                <a class="am-row" href="{{ route('admin.dashboard',$params+['page'=>$rows->currentPage(),'item'=>$area->id]) }}#am-detail"
                    @if($area->id===$chosen->id) aria-current="true" @endif>
                    <span class="am-name"><span class="am-tile"><svg aria-hidden="true"><use href="#am-i-{{ $area->symbol }}"/></svg></span><b>{{ $area->name }}</b></span>
                    <span>{{ $area->homes }}<span class="am-mobile"> {{ $area->homes==1?'house':'houses' }}</span></span>
                    <span aria-hidden="true" class="text-xl">›</span>
                </a>
            @empty
                <p class="py-10 text-center text-sm text-slate-600">{{ $q!==''?'No matches. Try another amenity.':'Add the first amenity to get started.' }}</p>
            @endforelse
            <nav aria-label="Amenity pages" class="da-title mt-4 text-sm">
                <span>{{ $rows->firstItem() ?? 0 }}–{{ $rows->lastItem() ?? 0 }} of {{ $rows->total() }}</span>
                <div class="am-pages">
                    @if($rows->previousPageUrl())<a aria-label="Previous page" href="{{ $rows->previousPageUrl() }}">‹</a>@endif
                    @for($i=max(1,$rows->currentPage()-2);$i<=min($rows->lastPage(),max(5,$rows->currentPage()+2));$i++)
                        <a href="{{ $rows->url($i) }}" @if($i===$rows->currentPage()) aria-current="page" @endif>{{ $i }}</a>
                    @endfor
                    @if($rows->nextPageUrl())<a aria-label="Next page" href="{{ $rows->nextPageUrl() }}">›</a>@endif
                </div>
            </nav>
        </div>
    </section>
    <section class="da-box" id="am-detail" tabindex="-1">
        <h2 class="mb-4">Amenity details</h2>
        @if($chosen)
            <div class="border-b border-slate-200 py-6 text-center">
                <span class="am-tile mx-auto"><svg width="72" height="72" aria-hidden="true"><use href="#am-i-{{ $chosen->symbol }}"/></svg></span>
                <h3 class="mt-4 text-3xl font-extrabold tracking-tight">{{ $chosen->name }}</h3>
            </div>
            <p class="am-metric my-6"><svg aria-hidden="true"><use href="#da-houses"/></svg>Used in {{ $chosen->homes }} {{ $chosen->homes==1?'house':'houses' }}</p>
            <h3 class="mb-3 text-lg font-extrabold">Listing preview</h3>
            <span class="am-chip"><svg aria-hidden="true"><use href="#am-i-{{ $chosen->symbol }}"/></svg><b>{{ $chosen->name }}</b></span>
            <div class="am-actions">
                @include('admin.amenity-form',['record'=>$chosen])
                @if($chosen->homes)
                    <button type="button" class="am-secondary" disabled aria-describedby="am-locked">Delete</button>
                @else
                    <details class="am-popup">
                        <summary class="am-danger">Delete</summary>
                        <form class="am-form" method="POST" action="{{ route('admin.amenities.destroy',$chosen->id) }}">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="version" value="{{ $version }}">
                            <input type="hidden" name="page" value="{{ $rows->currentPage() }}">
                            <input type="hidden" name="q" value="{{ $q }}">
                            <input type="hidden" name="sort" value="{{ $sort }}">
                            <h2>Delete {{ $chosen->name }}?</h2>
                            <p class="mt-3 text-sm">This will permanently remove this amenity.</p>
                            <label class="flex items-center gap-2"><input type="checkbox" name="confirm" value="1" required> I understand this cannot be undone.</label>
                            <div class="am-actions">
                                <button hidden type="button" data-cancel class="am-secondary">Cancel</button>
                                <button class="am-danger" type="submit">Delete amenity</button>
                            </div>
                        </form>
                    </details>
                @endif
            </div>
            @if($chosen->homes)
                <p id="am-locked" class="mt-4 flex items-start gap-2 text-sm text-slate-600">
                    <svg width="17" height="17" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="1.7" aria-hidden="true"><rect x="4" y="10" width="16" height="12" rx="2"/><path d="M7 10V7a5 5 0 0 1 10 0v3"/></svg>
                    Remove this amenity from all houses before deleting it.
                </p>
            @endif
            <a href="#am-work" class="da-link mt-4 inline-block xl:hidden">↑ Back to amenities</a>
        @else
            <p class="da-empty">Select an amenity to view its details.</p>
        @endif
    </section>
</div>
<dialog id="am-modal" aria-label="Manage amenity"></dialog>
