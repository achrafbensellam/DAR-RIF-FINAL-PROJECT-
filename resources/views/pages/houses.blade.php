@extends('layouts.main')

@section('content')
<section class="min-h-screen bg-[#f6f9fb] py-9 text-[#072237] lg:py-14" data-rentals>
    <div class="mx-auto w-[92%] max-w-[1360px]">
        <p class="mb-2 flex items-center gap-2 text-xs font-bold uppercase tracking-[.18em] text-cyan-800">
            <span class="h-0.5 w-7 bg-[#25cdf7]"></span> Al Hoceima
        </p>
        <h1 class="mb-7 text-3xl font-extrabold tracking-tight md:text-4xl">Find your stay</h1>
        @if ($errors->any())
            <ul role="alert" class="mb-5 rounded-xl bg-red-50 p-4 text-sm text-red-800">
                @foreach ($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        @endif
        <form method="GET" action="{{ route('houses.index') }}" role="search" data-search
              class="mb-9 rounded-3xl bg-white p-4 shadow-sm ring-1 ring-slate-200 sm:p-6">
            <div class="grid grid-cols-1 items-end gap-4 sm:grid-cols-2 lg:grid-cols-[1.3fr_1fr_1fr_0.7fr_auto]">
                <label class="min-w-0 text-sm font-bold">Neighborhood
                    <select name="neighborhood" class="mt-2 block min-h-[48px] w-full min-w-0 rounded-xl border border-slate-200 bg-white px-3 py-2 text-base font-medium text-slate-700 focus:border-cyan-700 focus:ring-cyan-600">
                        <option value="">All neighborhoods</option>
                        @foreach ($neighborhoods as $area)
                            <option value="{{ $area->name }}" @selected(($filters['neighborhood'] ?? '') === $area->name)>{{ $area->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="min-w-0 text-sm font-bold">Check-in
                    <input type="date" name="start_date" min="{{ $today }}" value="{{ $filters['start_date'] ?? '' }}" class="mt-2 block min-h-[48px] w-full min-w-0 rounded-xl border border-slate-200 bg-white px-3 py-2 text-base font-medium text-slate-700 focus:border-cyan-700 focus:ring-cyan-600">
                </label>
                <label class="min-w-0 text-sm font-bold">Check-out
                    <input type="date" name="end_date" min="{{ $today }}" value="{{ $filters['end_date'] ?? '' }}" class="mt-2 block min-h-[48px] w-full min-w-0 rounded-xl border border-slate-200 bg-white px-3 py-2 text-base font-medium text-slate-700 focus:border-cyan-700 focus:ring-cyan-600">
                </label>
                <label class="min-w-0 text-sm font-bold">Guests
                    <input type="number" inputmode="numeric" min="1" placeholder="Any" name="guests" value="{{ $filters['guests'] ?? '' }}" class="mt-2 block min-h-[48px] w-full min-w-0 rounded-xl border border-slate-200 bg-white px-3 py-2 text-base font-medium text-slate-700 focus:border-cyan-700 focus:ring-cyan-600">
                </label>
                <button type="submit" class="flex min-h-[48px] cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#25cdf7] px-6 font-bold hover:bg-cyan-300 sm:col-span-2 lg:col-span-1">
                    <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg>
                    Search
                </button>
            </div>
            <div class="mt-5 border-t border-slate-100 pt-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <label class="flex flex-wrap items-center gap-2 text-sm font-bold">Sort by
                        <select name="sort" class="min-h-[44px] rounded-xl border border-slate-200 bg-white py-2 pl-3 pr-9 text-sm font-medium focus:ring-cyan-600">
                            <option value="newest">Newest</option>
                            <option value="low" @selected(($filters['sort'] ?? '') === 'low')>Lowest price</option>
                            <option value="high" @selected(($filters['sort'] ?? '') === 'high')>Highest price</option>
                        </select>
                    </label>
                    <a href="{{ route('houses.index') }}" class="inline-flex min-h-[44px] items-center text-sm font-semibold text-cyan-800 underline underline-offset-4">Clear all</a>
                </div>
                <details class="mt-2" @if(isset($filters['min_price']) || isset($filters['max_price']) || !empty($filters['amenities'])) open @endif>
                    <summary class="min-h-[44px] cursor-pointer py-3 text-sm font-bold">Price &amp; amenities</summary>
                    <div class="mt-2 grid gap-6 lg:grid-cols-[1fr_2fr]">
                        <fieldset class="min-w-0">
                            <legend class="text-sm font-bold">Nightly price in MAD</legend>
                            <div class="mt-3 grid grid-cols-2 gap-3">
                                <label class="min-w-0 text-xs font-semibold">Minimum
                                    <input type="number" name="min_price" min="0" step="0.01" placeholder="0" value="{{ $filters['min_price'] ?? '' }}" class="mt-2 block min-h-[48px] w-full min-w-0 rounded-xl border border-slate-200 bg-white px-3 py-2 text-base font-medium text-slate-700 focus:border-cyan-700 focus:ring-cyan-600">
                                </label>
                                <label class="min-w-0 text-xs font-semibold">Maximum
                                    <input type="number" name="max_price" min="0" step="0.01" placeholder="Any" value="{{ $filters['max_price'] ?? '' }}" class="mt-2 block min-h-[48px] w-full min-w-0 rounded-xl border border-slate-200 bg-white px-3 py-2 text-base font-medium text-slate-700 focus:border-cyan-700 focus:ring-cyan-600">
                                </label>
                            </div>
                        </fieldset>
                        <fieldset class="min-w-0">
                            <legend class="text-sm font-bold">Must include</legend>
                            <div class="mt-3 flex flex-wrap gap-2">
                                @foreach ($amenities as $amenity)
                                    <label class="flex min-h-[44px] cursor-pointer items-center gap-2 rounded-full border border-slate-200 px-3 text-sm font-medium hover:border-cyan-600">
                                        <input type="checkbox" name="amenities[]" value="{{ $amenity->id }}" @checked(in_array($amenity->id, $filters['amenities'] ?? [])) class="h-4 w-4 rounded border-slate-300 text-cyan-700 accent-cyan-700">
                                        {{ $amenity->name }}
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    </div>
                    <button type="submit" class="mt-5 min-h-[44px] w-full cursor-pointer rounded-full bg-[#072237] px-6 text-sm font-bold text-white hover:bg-cyan-800 sm:w-auto">Apply filters</button>
                </details>
            </div>
        </form>
        <h2 class="text-2xl font-bold">{{ $houses->total() }} {{ $houses->total() == 1 ? 'home' : 'homes' }} found</h2>
        <p class="mb-6 mt-1 text-sm text-slate-600">
            @if ($nights)
                Average nightly price for {{ $nights }} {{ $nights === 1 ? 'night' : 'nights' }}, excluding fees.
            @else
                Standard nightly prices. Choose dates to check availability and seasonal rates.
            @endif
        </p>
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @forelse ($houses as $house)
                <x-house-card :house="$house" />
            @empty
                <div class="col-span-full rounded-3xl bg-white px-5 py-12 text-center">
                    <p class="font-semibold">No homes match your search.</p>
                    <a class="inline-flex min-h-[44px] items-center font-semibold text-cyan-800 underline" href="{{ route('houses.index') }}">Show all homes</a>
                </div>
            @endforelse
        </div>
        <div class="mt-9">{{ $houses->links() }}</div>
    </div>
</section>
@endsection
