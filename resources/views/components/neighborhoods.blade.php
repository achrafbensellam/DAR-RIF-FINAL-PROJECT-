@props(['neighborhoods'])

<section id="neighborhoods" aria-labelledby="areas-title" class="scroll-mt-28 bg-white py-12 text-[#072237] md:py-16 lg:py-20">
    <div class="mx-auto w-[92%] max-w-[1360px]">
        <div class="mb-7 flex flex-wrap items-end justify-between gap-5">
            <div>
                <p class="mb-2 flex items-center gap-2 text-xs font-bold uppercase tracking-[0.18em] text-cyan-800">
                    <span class="h-0.5 w-7 bg-[#25cdf7]"></span> Al Hoceima
                </p>
                <h2 id="areas-title" class="text-3xl font-extrabold tracking-tight sm:text-4xl">Explore neighborhoods</h2>
                <p class="mt-2 text-sm text-slate-600 sm:text-base">Choose a neighborhood to start your search.</p>
            </div>
            <label data-area-filter hidden class="cursor-pointer rounded-full border border-slate-200 px-4 py-3 text-sm font-semibold">
                <input type="checkbox" class="mr-2 h-4 w-4 rounded border-slate-300 text-cyan-700 accent-cyan-700">
                Within 1 km of the beach
            </label>
        </div>
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($neighborhoods as $area)
                @php
                    $fallback = asset('dar-areas/'.(($loop->index % 6) + 1).'.webp');
                    $photo = trim((string) $area->photo);
                    $usePhoto = $photo !== '' && !str_contains($photo, '..')
                        && !str_starts_with(strtolower(basename($photo)), 'default.')
                        && is_file(public_path($photo));
                    $km = $area->beach_distance_km;
                    $distance = $km === null ? 'Distance not listed' : ($km < 1
                        ? round($km * 1000).' m to beach'
                        : (float) $km.' km to beach');
                @endphp
                <article data-area data-km="{{ $km }}" class="group relative isolate min-h-[240px] overflow-hidden rounded-3xl bg-[#072237] sm:aspect-[4/3] sm:min-h-0">
                    <img src="{{ $usePhoto ? asset($photo) : $fallback }}" alt="" loading="lazy"
                        class="absolute inset-0 h-full w-full object-cover motion-safe:transition-transform motion-safe:duration-500 motion-safe:group-hover:scale-105">
                    <div class="absolute inset-0 bg-[linear-gradient(0deg,rgba(3,23,39,.94),rgba(3,23,39,.46)_32%,transparent_68%)]"></div>
                    <span class="absolute left-4 top-4 rounded-full bg-white/95 px-3.5 py-2 text-xs font-bold text-[#072237]">
                        {{ $area->houses_count }} {{ $area->houses_count == 1 ? 'home' : 'homes' }}
                    </span>
                    <div class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-2 p-5 text-white lg:p-6">
                        <div class="min-w-0">
                            <h3 class="truncate text-2xl font-bold tracking-tight">{{ $area->name }}</h3>
                            <p class="mt-1.5 flex items-center gap-2 text-sm font-medium">
                                <svg class="h-5 w-5 shrink-0 text-[#60e3ff]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                                    <path d="M2 15q2-2 5 0t5 0 5 0 5 0M2 20q2-2 5 0t5 0 5 0 5 0M7 11a5 5 0 0 1 10 0M12 2v1M3 6l1 1m17-1-1 1"/>
                                </svg>
                                {{ $distance }}
                            </p>
                        </div>
                        <button type="button" data-choose="{{ $area->name }}" hidden
                            aria-label="Choose {{ $area->name }} in search"
                            class="h-11 w-11 shrink-0 cursor-pointer rounded-full bg-white text-[#072237] after:absolute after:inset-0 group-hover:bg-[#25cdf7] focus-visible:ring-4 focus-visible:ring-cyan-300">
                            <svg class="mx-auto h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 19 19 5M6 5h13v13"/></svg>
                        </button>
                    </div>
                </article>
            @empty
                <p class="col-span-full">No neighborhoods to show yet.</p>
            @endforelse
        </div>
        <p data-area-empty role="status" hidden class="py-6 text-slate-600">No matches. Clear the beach filter to see all neighborhoods.</p>
    </div>
</section>
