<section id="about" data-why-darrif aria-labelledby="dar-why-title" class="scroll-mt-28 bg-white pb-12 pt-4 md:pb-16 lg:pb-20">
    <div class="mx-auto grid w-[92%] max-w-[1360px] overflow-hidden rounded-3xl bg-[#072237] text-white lg:grid-cols-2">
        <div class="relative aspect-[16/10] overflow-hidden sm:aspect-[2/1] lg:aspect-auto">
            <img data-why-photo src="{{ asset('images/darrif-door.webp') }}"
                 alt="A navy door framed by Moroccan tiles on a sunlit terrace overlooking the coast"
                 width="1672" height="941" loading="lazy" decoding="async"
                 class="absolute inset-0 h-full w-full object-cover object-[52%_center]">
        </div>

        <div class="px-5 py-8 sm:px-10 sm:py-12 lg:p-10 xl:p-16">
            <p class="flex items-center gap-3 text-xs font-bold uppercase tracking-[0.18em] text-[#66e0ff]">
                <span aria-hidden="true" class="h-0.5 w-7 bg-[#25cdf7]"></span> About us
            </p>
            <h2 id="dar-why-title" class="mt-3 text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl xl:text-5xl">
                Why choose Dar<span class="text-[#25cdf7]">Rif</span>?
            </h2>
            <p class="mt-4 max-w-lg text-base leading-7 text-slate-200">
                We help you find a home in Al Hoceima that fits your plans, from a weekend by the beach to a family stay in town.
            </p>

            <ul class="my-8 space-y-6">
                <li data-why-item class="flex items-start gap-4">
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-[#103b53] text-[#66e0ff]">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-6 w-6" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7">
                            <path d="M12 17s6-5.5 6-10a6 6 0 1 0-12 0c0 4.5 6 10 6 10Z"/>
                            <circle cx="12" cy="7" r="2"/>
                            <path d="M2 20q2-2 5 0t5 0 5 0 5 0"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-lg font-bold">Stay close to the beach</h3>
                        <p class="mt-1 text-sm leading-6 text-slate-300">Filter neighborhoods to see which are within 1 km of the shore.</p>
                    </div>
                </li>
                <li data-why-item class="flex items-start gap-4">
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-[#103b53] text-[#66e0ff]">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-6 w-6" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round">
                            <path d="M3 3h9l9 9a2 2 0 0 1 0 3l-6 6a2 2 0 0 1-3 0l-9-9Z"/>
                            <circle cx="8" cy="8" r="1.5"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-lg font-bold">Compare prices in dirhams</h3>
                        <p class="mt-1 text-sm leading-6 text-slate-300">See the standard nightly rate in MAD on every listing.</p>
                    </div>
                </li>
                <li data-why-item class="flex items-start gap-4">
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-[#103b53] text-[#66e0ff]">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-6 w-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m2 11 10-9 10 9M5 9v12h14V9m-10 5 2 2 4-4"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-lg font-bold">Know what’s included</h3>
                        <p class="mt-1 text-sm leading-6 text-slate-300">Check beds, guest capacity and amenities like WiFi or parking before you choose.</p>
                    </div>
                </li>
            </ul>

            <a href="#featured-houses" class="inline-flex min-h-[48px] w-full items-center justify-center gap-3 rounded-full bg-[#25cdf7] px-6 py-3 text-sm font-bold text-[#072237] hover:bg-[#77e5ff] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white motion-safe:transition-colors sm:w-auto">
                Explore stays
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 19 19 5M6 5h13v13"/>
                </svg>
            </a>
        </div>
    </div>
</section>
