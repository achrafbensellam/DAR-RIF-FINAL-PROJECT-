@auth
    @if (!auth()->user()->is_blocked)
        @if (auth()->user()->role === 'admin')
            <a class="block rounded-xl px-4 py-3 hover:bg-cyan-50 hover:text-[#072237]"
                href="{{ route('admin.dashboard') }}#owners">Pending owners</a>
        @elseif (auth()->user()->role === 'owner')
            @if (auth()->user()->is_approved)
                <a class="block rounded-xl px-4 py-3 hover:bg-cyan-50 hover:text-[#072237]"
                    href="{{ route('owner.dashboard') }}#homes">My homes</a>
            @else
                <a class="block rounded-xl px-4 py-3 hover:bg-cyan-50 hover:text-[#072237]"
                    href="{{ route('owner.waiting') }}">Approval status</a>
            @endif
            <a class="block rounded-xl px-4 py-3 hover:bg-cyan-50 hover:text-[#072237]"
                href="{{ route('profile.edit', ['tab' => 'verification']) }}">Owner verification</a>
        @elseif (auth()->user()->role === 'client')
            <a href="{{ route('trips.index') }}"
                class="block rounded-xl px-4 py-3
               hover:bg-cyan-50 hover:text-[#072237]">
                My trips
            </a>

            <a href="{{ route('favorites.index') }}"
                class="flex items-center gap-2 rounded-xl
               px-4 py-3 hover:bg-cyan-50
               hover:text-[#072237]">

                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">

                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0
                         L12 5.67l-1.06-1.06a5.5 5.5
                         0 0 0-7.78 7.78L12 21.23
                         l8.84-8.84a5.5 5.5 0 0 0 0-7.78z" />
                </svg>

                My favorites
            </a>

            <a href="{{ route('houses.index') }}"
                class="block rounded-xl px-4 py-3
               hover:bg-cyan-50 hover:text-[#072237]">
                Find a stay
            </a>
        @endif
    @endif
@endauth
