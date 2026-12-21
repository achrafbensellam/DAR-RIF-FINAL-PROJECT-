<header
    id="navbar"
    class="sticky top-0 z-50 w-full border-b border-slate-100
           bg-[#FCFCFC] transition-colors duration-300"
>
    <nav
        aria-label="Main navigation"
        class="mx-auto flex min-h-20 max-w-[1440px]
               items-center justify-between
               px-5 sm:px-8 lg:px-12 xl:px-20"
    >

        {{-- Logo --}}
        <a href="{{ url('/') }}"
           class="flex items-center gap-2">

            <img
                src="{{ asset('images/logo.png') }}"
                alt=""
                class="size-10 object-contain sm:size-12"
            >

            <span class="text-2xl font-extrabold tracking-tight
                         text-[#072237] sm:text-3xl">
                Dar<span class="text-[#087D9B]">Rif</span>
            </span>

        </a>

        {{-- Desktop navigation --}}
        <div class="hidden items-center gap-8 lg:flex xl:gap-12">

            <a href="{{ url('/') }}"
               class="nav-link"
               @if(request()->is('/')) aria-current="page" @endif>
                Home
            </a>

            <a href="{{ url('/houses') }}"
               class="nav-link"
               @if(request()->is('houses', 'houses/*')) aria-current="page" @endif>
                Houses
            </a>

            <a href="{{ url('/') }}#neighborhoods"
               class="nav-link">
                Neighborhoods
            </a>

            <a href="{{ url('/') }}#about"
               class="nav-link">
                About us
            </a>

        </div>

        {{-- Desktop authentication --}}
        <div class="hidden items-center gap-6 lg:flex">

            @guest

                <a href="{{ route('login') }}"
                   class="nav-link">
                    Log in
                </a>

                <a href="{{ route('register') }}"
                   class="nav-button">
                    Sign up

                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="18" height="18"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="M5 12h14"/>
                        <path d="m12 5 7 7-7 7"/>
                    </svg>
                </a>

            @endguest

            @auth

                <a href="{{ route('dashboard') }}"
                   class="nav-link">
                    Dashboard
                </a>

                <div class="relative" id="account-container">

                    <button
                        type="button"
                        id="account-button"
                        aria-expanded="false"
                        aria-controls="account-menu"
                        aria-label="Open account menu"
                        class="flex min-h-11 items-center gap-2
                               rounded-full border border-slate-200
                               py-1 pl-1 pr-3 hover:bg-slate-100"
                    >
                        <span class="flex size-9 items-center justify-center
                                     rounded-full bg-[#072237] font-semibold
                                     text-[#25CDF7]">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>

                        <svg xmlns="http://www.w3.org/2000/svg"
                             width="16" height="16"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             aria-hidden="true">
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </button>

                    {{-- Account dropdown --}}
                    <div
                        id="account-menu"
                        hidden
                        class="absolute right-0 top-full mt-3 w-56
                               rounded-2xl border border-slate-100
                               bg-white p-2 shadow-xl"
                    >
                        <div class="border-b border-slate-100 px-4 py-3">
                            <p class="truncate font-semibold text-[#072237]">
                                {{ auth()->user()->name }}
                            </p>

                            <p class="text-sm capitalize text-slate-500">
                                {{ auth()->user()->role }}
                            </p>
                        </div>

                        <a href="{{ route('profile.edit') }}"
                           class="block rounded-xl px-4 py-3
                                  hover:bg-slate-100">
                            My profile
                        </a>

                        @if(auth()->user()->role === 'client')

                            <a href="{{ url('/favorites') }}"
                               class="block rounded-xl px-4 py-3
                                      hover:bg-slate-100">
                                My favorites
                            </a>

                            <a href="{{ url('/trips') }}"
                               class="block rounded-xl px-4 py-3
                                      hover:bg-slate-100">
                                My trips
                            </a>

                        @endif

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit"
                                    class="w-full rounded-xl px-4 py-3
                                           text-left text-red-600
                                           hover:bg-red-50">
                                Log out
                            </button>

                        </form>
                    </div>
                </div>

            @endauth

        </div>

        {{-- Mobile hamburger button --}}
        <button
            id="menu-button"
            type="button"
            aria-label="Open navigation"
            aria-expanded="false"
            aria-controls="mobile-menu"
            class="flex size-11 flex-col items-center
                   justify-center gap-1.5 rounded-xl
                   bg-slate-100 lg:hidden"
        >
            <span class="menu-line h-0.5 w-6 rounded-full bg-[#072237]"></span>
            <span class="menu-line h-0.5 w-6 rounded-full bg-[#072237]"></span>
            <span class="menu-line h-0.5 w-6 rounded-full bg-[#072237]"></span>
        </button>

    </nav>

    {{-- Mobile navigation --}}
    <div
        id="mobile-menu"
        hidden
        class="absolute left-0 top-full max-h-[calc(100dvh-5rem)]
               w-full overflow-y-auto border-t border-slate-100
               bg-[#FCFCFC] px-5 pb-8 pt-4 shadow-xl
               sm:px-8 lg:hidden"
    >

        <nav aria-label="Mobile navigation"
             class="flex flex-col gap-1">

            <a href="{{ url('/') }}" class="mobile-link">
                Home
            </a>

            <a href="{{ url('/houses') }}" class="mobile-link">
                Houses
            </a>

            <a href="{{ url('/') }}#neighborhoods" class="mobile-link">
                Neighborhoods
            </a>

            <a href="{{ url('/') }}#about" class="mobile-link">
                About us
            </a>

            @auth

                <a href="{{ route('dashboard') }}" class="mobile-link">
                    Dashboard
                </a>

                <a href="{{ route('profile.edit') }}" class="mobile-link">
                    My profile
                </a>

                @if(auth()->user()->role === 'client')

                    <a href="{{ url('/favorites') }}" class="mobile-link">
                        My favorites
                    </a>

                    <a href="{{ url('/trips') }}" class="mobile-link">
                        My trips
                    </a>

                @endif

            @endauth

        </nav>

        <div class="mt-5 flex flex-col gap-3 border-t
                    border-slate-200 pt-5 sm:flex-row">

            @guest

                <a href="{{ route('login') }}"
                   class="flex min-h-12 flex-1 items-center justify-center
                          rounded-xl border border-[#072237]
                          font-semibold text-[#072237]">
                    Log in
                </a>

                <a href="{{ route('register') }}"
                   class="nav-button flex-1 justify-center">
                    Sign up
                </a>

            @endguest

            @auth

                <form method="POST" action="{{ route('logout') }}"
                      class="w-full">
                    @csrf

                    <button type="submit"
                            class="w-full rounded-xl bg-red-50
                                   py-3 font-semibold text-red-600">
                        Log out
                    </button>
                </form>

            @endauth

        </div>

    </div>

</header>