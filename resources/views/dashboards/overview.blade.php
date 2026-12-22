<section class="mx-auto w-[92%] max-w-[1280px] pt-8 text-[#072237] lg:pt-12">
    <header class="rounded-3xl bg-[#072237] px-6 py-9 text-[#FCFCFC] sm:p-10">
        <p class="text-sm font-bold uppercase tracking-widest text-[#25CDF7]">{{ $user->role }} dashboard</p>
        <h1 class="mt-3 break-words text-3xl font-extrabold tracking-tight sm:text-4xl">Welcome, {{ $user->name }}</h1>
        <nav class="mt-5 flex flex-wrap gap-2 text-sm font-bold" aria-label="Dashboard">
            <a class="rounded-xl bg-[#25CDF7] px-4 py-3 text-[#072237]" href="{{ route('profile.edit') }}">My profile</a>
            @include('components.role-menu')
        </nav>
    </header>
    <div class="my-6 grid gap-4 sm:grid-cols-3">
        @foreach ($stats as $title => $number)
            <div class="flex items-center justify-between gap-2 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:block">
                <p class="font-semibold text-slate-600">{{ $title }}</p>
                <p class="text-3xl font-extrabold text-[#087D9B] sm:mt-3">{{ $number }}</p>
            </div>
        @endforeach
    </div>
</section>
