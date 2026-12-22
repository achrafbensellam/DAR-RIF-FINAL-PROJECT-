@extends('layouts.main')

@section('content')

    @include('dashboards.overview')

    <section id="bookings"
        class="mx-auto mb-12 w-[92%] max-w-[1280px]
               scroll-mt-28 rounded-2xl border
               border-slate-200 bg-white p-5
               text-[#072237] sm:p-8">

        {{-- Section header --}}
        <div class="mb-6 flex flex-col gap-4
                    sm:flex-row sm:items-center
                    sm:justify-between">

            <h2 class="text-xl font-extrabold sm:text-2xl">
                My latest trips
            </h2>

            <a href="{{ route('trips.index') }}"
                class="inline-flex min-h-12 items-center
                       justify-center gap-3 rounded-full
                       bg-[#25CDF7] px-6 py-3
                       font-bold text-[#072237]
                       transition duration-300
                       hover:bg-cyan-300">

                <svg xmlns="http://www.w3.org/2000/svg"
                    width="20" height="20"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <rect x="3" y="4"
                        width="18" height="18" rx="2" />

                    <path d="M16 2v4M8 2v4M3 10h18" />
                    <path d="m9 16 2 2 4-4" />

                </svg>

                View all trips

            </a>

        </div>

        {{-- Latest trips --}}
        @forelse ($rows as $row)

            <div class="flex flex-wrap items-center
                        justify-between gap-3
                        border-t border-slate-100 py-5">

                <div>

                    <strong class="text-lg">
                        {{ $row->title }}
                    </strong>

                    <p class="mt-1 text-sm text-slate-600">
                        {{ $row->start_date }}
                        →
                        {{ $row->end_date }}
                    </p>

                </div>

                <span @class([
                    'rounded-full px-4 py-2 text-sm font-bold capitalize',

                    'bg-amber-50 text-amber-700' =>
                        $row->status === 'pending',

                    'bg-emerald-50 text-emerald-700' =>
                        $row->status === 'confirmed',

                    'bg-cyan-50 text-cyan-700' =>
                        $row->status === 'completed',

                    'bg-red-50 text-red-700' =>
                        $row->status === 'refused',

                    'bg-slate-100 text-slate-600' =>
                        $row->status === 'cancelled',
                ])>

                    {{ $row->status }}

                </span>

            </div>

        @empty

            <div class="py-10 text-center">

                <p class="mb-4 text-slate-500">
                    You have no bookings yet.
                </p>

                <a href="{{ route('houses.index') }}"
                    class="font-bold text-[#087D9B] hover:underline">

                    Explore homes →

                </a>

            </div>

        @endforelse

    </section>

@endsection