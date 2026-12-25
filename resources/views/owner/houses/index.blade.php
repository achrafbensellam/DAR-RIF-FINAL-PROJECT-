@extends('layouts.main')
@section('content')
    <section data-host class="mx-auto w-[92%] max-w-7xl pb-16 pt-6 text-[#072237]">
        <header class="relative isolate overflow-hidden rounded-3xl bg-[#072237] px-6 py-9 sm:p-12">
            <img alt="" src="{{ asset('darrif/coast.webp') }}"
                class="absolute inset-0 -z-20 h-full w-full object-cover object-center">
            <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#072237] via-[#072237]/80 to-[#072237]/30"></div>
            <p class="text-xs font-extrabold uppercase tracking-[.2em] text-[#65DFFF]">
                {{ $admin ? 'Administration' : 'Owner dashboard' }}</p>
            <h1 class="mt-3 break-words text-3xl font-extrabold tracking-tight text-white sm:text-5xl">Welcome,
                {{ explode(' ', trim($user->name))[0] }}</h1>
            <div class="mt-7 flex flex-wrap gap-3 text-sm font-bold">
                @unless ($admin)
                    <a class="inline-flex min-h-12 items-center gap-2 rounded-full bg-[#25CDF7] px-5 hover:bg-cyan-300"
                        href="{{ route('owner.houses.create') }}"><span aria-hidden="true" class="text-xl">+</span> Add a
                        home</a>
                    <a href="{{ route('owner.bookings.index') }}"
                        class="inline-flex min-h-12 items-center justify-center
          gap-2 rounded-full border border-white/50
          bg-white/10 px-5 text-white
          transition duration-300 hover:bg-white/20">

                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">

                            <rect x="3" y="4" width="18" height="18" rx="2" />

                            <path d="M16 2v4M8 2v4M3 10h18" />

                            <path d="m9 16 2 2 4-4" />

                        </svg>

                        Manage bookings
                    </a>
                    <a href="{{ route('owner.blocked.index') }}"
                        class="inline-flex min-h-12 items-center
           justify-center gap-2 rounded-full
           border border-white/50 bg-white/10
           px-5 py-3 font-bold text-white
           transition duration-300
           hover:bg-white/20">

                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">

                            <rect x="3" y="4" width="18" height="18" rx="2" />

                            <path d="M16 2v4M8 2v4M3 10h18" />
                            <path d="m10 14 4 4m0-4-4 4" />

                        </svg>

                        Availability calendar

                    </a>
                    <a href="{{ route('owner.reviews.index') }}"
                        class="inline-flex min-h-12 items-center
           justify-center gap-2 rounded-full
           border border-white/50 bg-white/10
           px-5 py-3 font-bold text-white
           transition duration-300
           hover:bg-white/20">

                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">

                            <path d="M12 2 15.09 8.26
                         22 9.27 17 14.14
                         18.18 21.02 12 17.77
                         5.82 21.02 7 14.14
                         2 9.27 8.91 8.26 12 2Z" />

                        </svg>

                        Guest reviews

                    </a>
                @endunless
                <a href="{{ route('profile.edit') }}"
                    class="inline-flex min-h-12 items-center rounded-full border border-white/50 bg-[#072237]/40 px-5 text-white hover:bg-[#072237]">My
                    profile</a>
            </div>
        </header>
        @include('owner.houses.notice')
        <div id="homes" class="mt-6 grid scroll-mt-28 grid-cols-2 gap-3 sm:grid-cols-4">
            @foreach (['all' => 'All homes', 'live' => 'Published', 'pending' => 'In review', 'draft' => 'Drafts'] as $key => $title)
                <a href="{{ route('owner.houses.index', ['status' => $key]) }}#homes"
                    @if ($key === $filter) aria-current="page" @endif
                    class="rounded-2xl border p-4 transition sm:p-5 {{ $key === $filter ? 'border-[#087D9B] bg-cyan-50' : 'border-slate-200 bg-white hover:border-[#087D9B]' }}">
                    <span class="text-sm font-semibold text-slate-600">{{ $title }}</span>
                    <strong class="mt-1 block text-3xl tracking-tight">{{ $counts[$key] }}</strong>
                </a>
            @endforeach
        </div>
        <h2 class="mb-5 mt-9 text-2xl font-extrabold tracking-tight">{{ $admin ? 'All listings' : 'My homes' }}</h2>
        @include('owner.houses.cards')
    </section>
@endsection
