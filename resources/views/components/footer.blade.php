<footer data-dar-footer class="bg-[#072237] text-sm text-slate-300">
    <div class="mx-auto grid w-[90%] max-w-[1280px] grid-cols-2 gap-x-4 gap-y-8 pt-12 sm:grid-cols-3 lg:grid-cols-[1.65fr_1fr_1fr_1fr] lg:gap-10 lg:pt-16">
        <div class="col-span-2 sm:col-span-3 lg:col-span-1">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-3 rounded-lg text-3xl font-extrabold tracking-tight text-white focus-visible:outline-cyan-300">
                <img src="{{ asset('images/darrif-footer.webp') }}" width="46" height="46" alt="" class="h-12 w-12 rounded-2xl bg-white object-contain p-1.5">
                <span>Dar<span class="text-[#25cdf7]">Rif</span></span>
            </a>
            <p class="mt-4 max-w-[290px] leading-6">Find a home between the Rif Mountains and the Mediterranean Sea.</p>
            <p class="mt-4 flex items-center gap-2 font-semibold text-white">
                <svg aria-hidden="true" class="h-5 w-5 text-[#25cdf7]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                    <path d="M12 22S4 14 4 9a8 8 0 1 1 16 0Q20 14 12 22Z"/><circle cx="12" cy="9" r="3"/>
                </svg>
                Al Hoceima, Morocco
            </p>
        </div>

        <nav aria-label="Explore DarRif">
            <h2 class="mb-2 text-base font-bold text-white">Explore</h2>
            <a href="{{ url('/') }}#featured-houses" class="flex min-h-[44px] w-fit cursor-pointer items-center rounded-sm hover:text-[#25cdf7] focus-visible:outline-cyan-300 motion-safe:transition-colors">Featured stays</a>
            <a href="{{ url('/') }}#neighborhoods" class="flex min-h-[44px] w-fit cursor-pointer items-center rounded-sm hover:text-[#25cdf7] focus-visible:outline-cyan-300 motion-safe:transition-colors">Neighborhoods</a>
            <a href="{{ url('/') }}#reviews" class="flex min-h-[44px] w-fit cursor-pointer items-center rounded-sm hover:text-[#25cdf7] focus-visible:outline-cyan-300 motion-safe:transition-colors">Guest reviews</a>
        </nav>

        <nav aria-label="About DarRif">
            <h2 class="mb-2 text-base font-bold text-white">DarRif</h2>
            <a href="{{ url('/') }}#about" class="flex min-h-[44px] w-fit cursor-pointer items-center rounded-sm hover:text-[#25cdf7] focus-visible:outline-cyan-300 motion-safe:transition-colors">About us</a>
            <a href="{{ url('/') }}#how-it-works" class="flex min-h-[44px] w-fit cursor-pointer items-center rounded-sm hover:text-[#25cdf7] focus-visible:outline-cyan-300 motion-safe:transition-colors">How it works</a>
            <a href="{{ url('/') }}#become-a-host" class="flex min-h-[44px] w-fit cursor-pointer items-center rounded-sm hover:text-[#25cdf7] focus-visible:outline-cyan-300 motion-safe:transition-colors">Become a host</a>
        </nav>

        <nav aria-label="Account" class="col-span-2 sm:col-span-1">
            <h2 class="mb-2 text-base font-bold text-white">My account</h2>
            @auth
                <a href="{{ route('dashboard') }}" class="flex min-h-[44px] w-fit cursor-pointer items-center rounded-sm hover:text-[#25cdf7] focus-visible:outline-cyan-300 motion-safe:transition-colors">Dashboard</a>
                <a href="{{ route('profile.edit') }}" class="flex min-h-[44px] w-fit cursor-pointer items-center rounded-sm hover:text-[#25cdf7] focus-visible:outline-cyan-300 motion-safe:transition-colors">Edit profile</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex min-h-[44px] w-fit cursor-pointer items-center rounded-sm hover:text-[#25cdf7] focus-visible:outline-cyan-300 motion-safe:transition-colors">Log out</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="flex min-h-[44px] w-fit cursor-pointer items-center rounded-sm hover:text-[#25cdf7] focus-visible:outline-cyan-300 motion-safe:transition-colors">Log in</a>
                <a href="{{ route('register') }}" class="flex min-h-[44px] w-fit cursor-pointer items-center rounded-sm hover:text-[#25cdf7] focus-visible:outline-cyan-300 motion-safe:transition-colors">Create an account</a>
            @endauth
        </nav>
    </div>

    {{-- The Rif coastline at dusk --}}
    <div class="overflow-hidden" aria-hidden="true">
        <svg viewBox="0 0 1440 112" class="relative left-1/2 block h-auto w-full min-w-[800px] -translate-x-1/2" fill="none">
            <path d="M0 6 80 25 145 17 217 45 282 34 380 70 510 87H0ZM1440 4 1328 24 1266 19 1150 57 1070 45 955 80 846 87h594Z" fill="#0d344c"/>
            <path d="M0 34 94 41 151 55 201 48 262 67 303 59 368 80 460 87H0ZM1440 29 1321 54 1298 49 1205 71 1136 58 1042 83 944 87h496Z" fill="#11465d"/>
            <g stroke="#52d8ed" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                <path data-sea d="M0 87H1440" opacity=".45"/>
                <path d="M675 87a45 45 0 0 1 90 0" fill="#15526a"/>
                <path d="M686 68h68m-74 10h80m-40-49V18m-38 27-7-8m83 8 7-8m-101 36-10-3m122 3 10-3"/>
                <path d="M663 95h80m12 0h14m-81 8h67m-42 7h21M529 47q9-2 15 6 5-9 15-9m-79 15q7-2 11 3 3-6 10-7m376-19q10-2 14 5 4-9 14-9"/>
                <path d="m900 75 7 8h33l8-8zm21-40-16 34h16zm5 12v22h14Z" opacity=".85"/>
            </g>
        </svg>
    </div>
    <div class="mx-auto flex w-[90%] max-w-[1280px] flex-wrap items-center justify-between gap-3 py-5 text-xs sm:text-sm">
        <p>© {{ now()->year }} DarRif. All rights reserved.</p>
        <a data-back-top href="#top" class="inline-flex min-h-[44px] items-center gap-3 rounded-lg font-semibold text-white hover:text-[#25cdf7] focus-visible:outline-cyan-300">
            Back to top
            <span class="grid h-11 w-11 place-items-center rounded-full bg-[#25cdf7] text-[#072237]">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21V3m-7 7 7-7 7 7"/></svg>
            </span>
        </a>
    </div>
</footer>
