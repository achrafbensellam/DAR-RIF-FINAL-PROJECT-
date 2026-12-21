{{-- @props(['featuredHouses'])

<section id="featured-houses" class="bg-[#FCFCFC] py-14 lg:py-20">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        
        <div class="mb-8 text-center">

            <h2 class="text-3xl font-extrabold tracking-tight
                       text-[#072237] md:text-4xl">

                Featured Rentals

            </h2>

            <p class="mt-2 text-sm text-slate-500 md:text-base">
                Discover your next stay in Al Hoceima.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-6
                    sm:grid-cols-2
                    lg:grid-cols-3
                    xl:grid-cols-4">

            @forelse ($featuredHouses as $house)

                <x-house-card :house="$house" />

            @empty

                <p class="col-span-full py-12 text-center text-slate-500">
                    No houses available.
                </p>

            @endforelse

        </div>

    </div>

</section> --}}
@props(['featuredHouses'])

<section id="featured-houses" aria-labelledby="featured-title" class="bg-[#f6f9fb] py-12 text-[#072237] md:py-16">
    <div class="mx-auto w-[92%] max-w-[1360px]">
        <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="mb-2 flex items-center gap-2 text-xs font-bold uppercase tracking-[.18em] text-cyan-800">
                    <span class="h-0.5 w-7 bg-[#25cdf7]"></span>Al Hoceima
                </p>
                <h2 id="featured-title" class="text-3xl font-extrabold tracking-tight sm:text-4xl">Featured stays</h2>
            </div>
            <div class="flex items-center gap-2" data-card-nav hidden>
                <span data-page aria-live="polite" class="mr-3 text-sm font-semibold text-slate-600"></span>
                <button type="button" data-dir="-1" aria-label="Previous homes" class="grid h-11 w-11 cursor-pointer place-items-center rounded-full border border-slate-300 bg-white hover:border-cyan-600 disabled:cursor-default disabled:opacity-40">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 12H4m7-7-7 7 7 7"/></svg>
                </button>
                <button type="button" data-dir="1" aria-label="Next homes" class="grid h-11 w-11 cursor-pointer place-items-center rounded-full bg-[#072237] text-white hover:bg-cyan-800 disabled:cursor-default disabled:opacity-40">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 12h16m-7-7 7 7-7 7"/></svg>
                </button>
            </div>
        </div>
        <div data-grid class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @forelse ($featuredHouses as $house)
                <x-house-card :house="$house" />
            @empty
                <p class="col-span-full">No published homes yet.</p>
            @endforelse
        </div>
    </div>
</section>