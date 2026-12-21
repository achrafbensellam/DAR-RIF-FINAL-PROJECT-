<section id="become-a-host" data-host aria-labelledby="host-title" class="scroll-mt-28 bg-white py-12 text-[#072237] md:py-16 lg:py-20">
    <div class="mx-auto grid w-[92%] max-w-[1280px] items-center gap-8 lg:grid-cols-2 lg:gap-14">
        <div class="overflow-hidden rounded-3xl bg-sky-50 lg:order-last">
            <img data-host-photo src="{{ asset('images/darrif-host.webp') }}" width="1254" height="1254"
                alt="A host serving mint tea on a terrace overlooking the Rif coast"
                class="aspect-square w-full object-cover object-top" loading="lazy" decoding="async">
        </div>
        <div>
            <p class="mb-4 flex items-center gap-3 text-xs font-bold uppercase tracking-[0.18em] text-cyan-800">
                <span class="h-0.5 w-7 bg-[#25cdf7]"></span> Become a host
            </p>
            <h2 id="host-title" class="text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl">
                Share your home<br>in <span class="text-cyan-700">Al Hoceima.</span>
            </h2>
            <p class="mt-4 max-w-lg leading-7 text-slate-600">Own a place in Al Hoceima? Welcome guests on the dates you choose, at a nightly rate you set.</p>

            <div data-estimator hidden class="mt-6 rounded-3xl bg-[#eff8fb] p-5 sm:p-6">
                <h3 class="text-lg font-bold">Estimate your monthly rental income</h3>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <label class="text-sm font-semibold">
                        Nightly rate (MAD)
                        <input data-price type="number" inputmode="decimal" min="1" max="999999.99" step="0.01" value="600" required
                            class="mt-2 block min-h-[46px] w-full min-w-0 rounded-xl border border-slate-300 bg-white px-3 py-2 text-base focus:ring-2 focus:ring-cyan-600">
                    </label>
                    <label class="text-sm font-semibold">
                        Booked nights
                        <input data-nights type="number" inputmode="numeric" min="1" max="31" step="1" value="10" required
                            class="mt-2 block min-h-[46px] w-full min-w-0 rounded-xl border border-slate-300 bg-white px-3 py-2 text-base focus:ring-2 focus:ring-cyan-600">
                    </label>
                </div>
                <div class="mt-5 border-t border-cyan-900/15 pt-4">
                    <p class="text-sm text-slate-600">Estimated gross income</p>
                    <output data-total aria-live="polite" class="mt-1 block text-2xl font-extrabold tracking-tight text-cyan-800 sm:text-3xl"></output>
                    <p class="mt-1 text-xs leading-5 text-slate-600">Example only, before expenses and taxes. Bookings are not guaranteed.</p>
                </div>
            </div>

            <a href="{{ auth()->check() ? route('dashboard') : route('register') }}"
               class="mt-6 inline-flex min-h-[50px] w-full items-center justify-center gap-3 rounded-full bg-[#072237] px-7 py-3 text-sm font-bold text-white hover:bg-cyan-800 focus-visible:ring-4 focus-visible:ring-cyan-300 motion-safe:transition-colors sm:w-auto">
                {{ auth()->check() ? 'Go to dashboard' : 'Create an account' }}
                <svg class="h-5 w-5 text-[#25cdf7]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 19 19 5M6 5h13v13"/></svg>
            </a>
        </div>
    </div>
</section>
