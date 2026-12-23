<div class="dar-hero">
    <section class="relative isolate overflow-hidden bg-[#072237] py-12 text-left text-white md:py-16 lg:py-20 xl:py-24" aria-label="Al Hoceima gallery">
        <img data-slide class="pointer-events-none absolute inset-0 h-full w-full object-cover object-[64%_center]" src="{{ asset('images/darrif-pool.webp') }}" alt="" fetchpriority="high">
        <img data-slide class="pointer-events-none absolute inset-0 h-full w-full object-cover object-[64%_center]" src="{{ asset('images/darrif-coast.webp') }}" alt="">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-[#041833]/50 md:bg-transparent md:bg-[linear-gradient(90deg,rgba(4,24,51,.83),rgba(8,32,76,.48)_46%,transparent_82%)]"></div>
        <div class="relative mx-auto w-[92%] max-w-[1320px] lg:w-[88%]">
            <div data-hero-location class="inline-flex items-center gap-2 rounded-full border border-white/30 bg-slate-900/40 px-4 py-2 text-xs font-semibold md:text-sm"><span class="h-2 w-2 rounded-full bg-[#25cdf7]"></span>Al Hoceima, Morocco</div>
            <h1 class="my-4 text-[clamp(2.4rem,10.8vw,4.25rem)] font-extrabold leading-[1.02] tracking-[-0.05em] lg:text-[clamp(4rem,5.7vw,6.375rem)]">Find your next<br>coastal home</h1>
            <p class="max-w-sm text-base font-medium leading-relaxed md:max-w-xl md:text-lg">Discover apartments and villas for rent along<br class="hidden md:block"> the Mediterranean coast of Al Hoceima.</p>
            <form class="mt-7 grid w-full max-w-[840px] grid-cols-2 items-center gap-2 rounded-3xl bg-white p-3 text-slate-900 shadow-xl md:grid-cols-[1.3fr_1fr_1fr_0.85fr] lg:grid-cols-[1.35fr_1fr_1fr_0.85fr_auto] lg:gap-0 lg:rounded-full lg:p-2" id="finder" role="search" method="GET" action="{{ route('houses.index') }}">
                <label class="grid min-w-0 grid-cols-[18px_minmax(0,1fr)] items-center gap-x-1.5 rounded-lg px-1 py-1 text-xs font-bold focus-within:ring-2 focus-within:ring-cyan-700 md:rounded-none md:px-2 lg:px-3 col-span-2 md:col-span-1 md:border-r md:border-slate-200"><svg class="h-5 w-5 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22S4 14 4 9a8 8 0 1 1 16 0Q20 14 12 22ZM15 9a3 3 0 1 1-6 0 3 3 0 1 1 6 0"/></svg>
                    <span>Where</span>
                    <select class="min-h-[30px] w-full min-w-0 cursor-pointer border-0 bg-transparent appearance-auto bg-none p-0 text-sm font-medium text-slate-600 focus:outline-none focus:ring-0 col-start-2 " name="neighborhood">
                        <option value="">All neighborhoods</option>
                        @foreach ($neighborhoods as $area)
                            <option value="{{ $area->name }}">{{ $area->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="grid min-w-0 grid-cols-[18px_minmax(0,1fr)] items-center gap-x-1.5 rounded-lg px-1 py-1 text-xs font-bold focus-within:ring-2 focus-within:ring-cyan-700 md:rounded-none md:px-2 lg:px-3 md:border-r md:border-slate-200"><svg class="h-5 w-5 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 5H21V21H3ZM7 3v5m10-5v5M3 11h18"/></svg>
                    <span>Check-in</span>
                    <input class="col-span-2 min-h-[30px] w-full min-w-0 border-0 bg-transparent p-0 text-sm font-medium text-slate-600 focus:outline-none focus:ring-0 lg:col-span-1 lg:col-start-2" type="date" required name="start_date" aria-label="Check-in">
                </label>
                <label class="grid min-w-0 grid-cols-[18px_minmax(0,1fr)] items-center gap-x-1.5 rounded-lg px-1 py-1 text-xs font-bold focus-within:ring-2 focus-within:ring-cyan-700 md:rounded-none md:px-2 lg:px-3 md:border-r md:border-slate-200"><svg class="h-5 w-5 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 5H21V21H3ZM7 3v5m10-5v5M3 11h18"/></svg>
                    <span>Check-out</span>
                    <input class="col-span-2 min-h-[30px] w-full min-w-0 border-0 bg-transparent p-0 text-sm font-medium text-slate-600 focus:outline-none focus:ring-0 lg:col-span-1 lg:col-start-2" type="date" required name="end_date" aria-label="Check-out">
                </label>
                <label class="grid min-w-0 grid-cols-[18px_minmax(0,1fr)] items-center gap-x-1.5 rounded-lg px-1 py-1 text-xs font-bold focus-within:ring-2 focus-within:ring-cyan-700 md:rounded-none md:px-2 lg:px-3 "><svg class="h-5 w-5 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M13 8a4 4 0 1 1-8 0 4 4 0 1 1 8 0M2 21q0-7 7-7t7 7m0-17a4 4 0 0 1 0 8m2 3q4 1 4 6"/></svg>
                    <span>Guests</span>
                    <select class="min-h-[30px] w-full min-w-0 cursor-pointer border-0 bg-transparent appearance-auto bg-none p-0 text-sm font-medium text-slate-600 focus:outline-none focus:ring-0 col-span-2 lg:col-span-1 lg:col-start-2 " name="guests">
                        <option value="1">1 guest</option>
                        <option value="2" selected>2 guests</option>
                        <option value="3">3 guests</option>
                        <option value="4">4 guests</option>
                        <option value="5">5 guests</option>
                        <option value="6">6 guests</option>
                        <option value="7">7 guests</option>
                        <option value="8">8 guests</option>
                    </select>
                </label>
                <button type="submit" class="flex min-h-[56px] cursor-pointer items-center justify-center gap-2 rounded-full bg-[#141935] px-2 text-sm font-bold text-white hover:bg-cyan-800 focus-visible:ring-2 focus-visible:ring-cyan-600 md:col-span-4 lg:col-span-1 lg:px-6"><svg class="h-5 w-5 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 10.5a7.5 7.5 0 1 1-15 0 7.5 7.5 0 1 1 15 0M16 16l6 6"/></svg> Search</button>
            </form>
        <div class="mt-8 hidden items-center gap-5 text-sm font-semibold md:flex lg:gap-8">
        <span class="flex items-center gap-2"><svg class="h-5 w-5 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path d="M12 22S4 14 4 9a8 8 0 1 1 16 0Q20 14 12 22ZM15 9a3 3 0 1 1-6 0 3 3 0 1 1 6 0"/></svg>Local neighborhoods</span>
        <span class="flex items-center gap-2"><svg class="h-5 w-5 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path d="M3 5H21V21H3ZM7 3v5m10-5v5M3 11h18"/></svg>Nightly rentals</span>
        <span class="flex items-center gap-2"><svg class="h-5 w-5 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path d="M12 21 3 12C-3 5 7 -1 12 6C17 -1 27 5 21 12Z"/></svg>Save favorites</span>
        </div></div>
        <div class="relative mt-5 flex justify-center md:absolute md:bottom-3 md:right-[5%] md:mt-0 lg:bottom-10">
            <span class="sr-only" aria-live="polite"><svg class="h-5 w-5 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22S4 14 4 9a8 8 0 1 1 16 0Q20 14 12 22ZM15 9a3 3 0 1 1-6 0 3 3 0 1 1 6 0"/></svg> <span id="caption">Terrace by the sea</span></span>
            <div class="flex items-center gap-2"><span class="mr-2 hidden rounded-full bg-slate-900/50 px-3 py-1 text-xs font-semibold lg:inline" id="count">01 &nbsp; / &nbsp; 02</span>
            <button class="flex h-11 w-11 cursor-pointer items-center justify-center rounded-full border border-white/80 bg-slate-900/50 hover:bg-white hover:text-slate-900" type="button" aria-label="Previous photo" data-step="-1"><svg class="h-5 w-5 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12H3m7-7-7 7 7 7"/></svg></button>
            <button class="flex h-11 w-11 cursor-pointer items-center justify-center rounded-full border border-white/80 bg-slate-900/50 hover:bg-white hover:text-slate-900" type="button" aria-label="Next photo" data-step="1"><svg class="h-5 w-5 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12h18m-7-7 7 7-7 7"/></svg></button></div>
        </div>
    </section>
</div>
