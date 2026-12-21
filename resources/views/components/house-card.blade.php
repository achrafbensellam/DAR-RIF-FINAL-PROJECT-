{{-- @props(['house'])

<article
    data-house-card
    class="group relative overflow-hidden rounded-2xl
           bg-white border border-slate-100 shadow-sm
           transition-shadow duration-300 hover:shadow-xl">

   
    <div class="relative aspect-[4/3] overflow-hidden rounded-2xl">

        <img
            src="{{ asset($house->photos->first()?->path ?? 'houses/default.jpg') }}"
            alt="{{ $house->title }}"
            loading="lazy"
            class="h-full w-full object-cover
                   motion-safe:transition-transform
                   motion-safe:duration-500
                   motion-safe:group-hover:scale-105"
        >

       
        <div class="absolute bottom-3 left-3 rounded-full
                    bg-white px-4 py-2 shadow-sm">

            <span class="font-bold text-[#072237]">
                {{ number_format($house->price_per_night, 0) }} MAD
            </span>

            <span class="text-xs text-slate-500">
                / night
            </span>

        </div>

    </div>

   
    <div class="p-5">

        <h3 class="truncate text-lg font-bold text-[#072237]">
            {{ $house->title }}
        </h3>

    
        <div class="mt-2 flex items-center gap-2 text-sm text-slate-500">

            <svg xmlns="http://www.w3.org/2000/svg"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke-width="1.7"
                 stroke="currentColor"
                 class="h-5 w-5 text-cyan-700"
                 aria-hidden="true">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M12 21s7-6 7-12a7 7 0 1 0-14 0c0 6 7 12 7 12Z"/>

                <circle cx="12" cy="9" r="2.5"/>

            </svg>

            <span>
                {{ $house->neighborhood?->name }}, Al Hoceima
            </span>

        </div>

        
        <div class="mt-4 flex flex-wrap items-center
                    justify-between gap-2 border-t
                    border-slate-100 pt-4 text-sm
                    text-slate-600">

            <span>{{ $house->beds }} Beds</span>

            <span>{{ $house->bathrooms }} Baths</span>

            <span>{{ $house->max_guests }} Guests</span>

        </div>

    </div>

</article> --}}
@props(['house'])
@php
    $cover = $house->photos->sortBy('position')->pluck('path')
        ->first(fn ($path) => filled($path) && $path !== 'houses/default.jpg') ?? 'houses/default.jpg';
@endphp

<article data-house-card class="group min-w-0 rounded-[22px] bg-white p-2.5 shadow-[0_4px_24px_rgba(7,34,55,.06)] ring-1 ring-slate-200/70 hover:shadow-lg motion-safe:transition-shadow">
    <div class="flex h-full flex-col">
        <div class="relative aspect-[4/3] overflow-hidden rounded-2xl bg-slate-100">
            <img src="{{ asset($cover) }}" data-fallback="{{ asset('houses/default.jpg') }}" alt="{{ $house->title }}" loading="lazy"
                 class="h-full w-full object-cover motion-safe:transition-transform motion-safe:duration-500 motion-safe:group-hover:scale-105">
            <span class="absolute left-3 top-3 rounded-full bg-white/95 px-3 py-1.5 text-xs font-bold capitalize text-[#072237]">{{ $house->type }}</span>
        </div>
        <div class="flex flex-1 flex-col px-2 pb-2 pt-4 text-[#072237]">
            <h3 class="truncate text-lg font-extrabold tracking-tight" title="{{ $house->title }}">{{ $house->title }}</h3>
            <p class="mt-1 flex items-center gap-1.5 text-sm text-slate-600"><svg class="h-4 w-4 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22S4 14 4 9a8 8 0 1 1 16 0Q20 14 12 22ZM15 9a3 3 0 1 1-6 0 3 3 0 1 1 6 0"/></svg> {{ $house->neighborhood?->name ?? 'Al Hoceima' }}</p>
            <div class="my-4 flex flex-wrap items-center gap-x-3 gap-y-2 text-xs font-semibold text-slate-700">
                <span class="flex items-center gap-1"><svg class="h-4 w-4 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 20V5m0 12h20v3m0-3v-4q0-3-3-3h-8v7M2 14h9M9 10a2 2 0 1 1-4 0 2 2 0 1 1 4 0"/></svg> {{ $house->beds }} {{ $house->beds == 1 ? 'bed' : 'beds' }}</span>
                <span class="flex items-center gap-1"><svg class="h-4 w-4 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12h20m-19 0v2q0 5 5 5h8q5 0 5-5v-2M6 19l-1 2m13-2 1 2M5 12V6a3 3 0 0 1 6 0M9 7h4"/></svg> {{ $house->bathrooms }} {{ $house->bathrooms == 1 ? 'bath' : 'baths' }}</span>
                <span class="flex items-center gap-1"><svg class="h-4 w-4 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M13 8a4 4 0 1 1-8 0 4 4 0 1 1 8 0M2 21q0-7 7-7t7 7m0-17a4 4 0 0 1 0 8m2 3q4 1 4 6"/></svg> {{ $house->max_guests }} {{ $house->max_guests == 1 ? 'guest' : 'guests' }}</span>
            </div>
            <div class="mb-4 flex flex-wrap items-center gap-1.5">
                @foreach ($house->amenities->take(2) as $amenity)
                    <x-stay-amenity :name="$amenity->name" />
                @endforeach
                @if ($house->amenities->count() > 2)
                    <span class="text-xs font-semibold text-slate-600">+{{ $house->amenities->count() - 2 }} more</span>
                @endif
            </div>
            <div class="mt-auto flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3">
                <p><strong class="text-lg font-extrabold">{{ rtrim(rtrim(number_format($house->price_per_night, 2), '0'), '.') }} MAD</strong> <span class="text-xs text-slate-500">/ night</span></p>
                <button type="button" data-open hidden aria-label="View details for {{ $house->title }}"
                    class="grid h-11 w-11 cursor-pointer place-items-center rounded-full bg-[#072237] text-white hover:bg-cyan-800 focus-visible:ring-4 focus-visible:ring-cyan-300"><svg class="h-4 w-4 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 19 19 5M6 5h13v13"/></svg></button>
            </div>
        </div>
    </div>
    <dialog aria-label="{{ $house->title }}" class="fixed inset-0 m-auto max-h-[88vh] w-[92%] max-w-lg overflow-y-auto rounded-3xl bg-white p-0 text-[#072237] backdrop:bg-slate-950/60">
        <button type="button" data-close aria-label="Close" class="absolute right-3 top-3 grid h-11 w-11 cursor-pointer place-items-center rounded-full bg-white shadow"><svg class="h-4 w-4 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 6l12 12M6 18 18 6"/></svg></button>
        <img src="{{ asset($cover) }}" data-fallback="{{ asset('houses/default.jpg') }}" alt="{{ $house->title }}" loading="lazy" class="max-h-60 w-full object-cover">
        <div class="space-y-4 p-6">
            <h3 class="text-2xl font-bold">{{ $house->title }}</h3>
            <p>{{ $house->neighborhood?->name ?? 'Al Hoceima' }} · {{ rtrim(rtrim(number_format($house->price_per_night, 2), '0'), '.') }} MAD / night</p>
            <p class="text-sm leading-relaxed text-slate-600">{{ $house->description }}</p>
            <div class="flex flex-wrap gap-2">@forelse ($house->amenities as $amenity)
                    <x-stay-amenity :name="$amenity->name" />
                @empty
                    <span>Facilities not listed yet.</span>
                @endforelse</div>
        </div>
    </dialog>
</article>