@extends('layouts.main')
@section('content')
    @include('dashboards.overview')
    <section id="owners" class="mx-auto mb-12 w-[92%] max-w-[1280px] scroll-mt-28 rounded-2xl border border-slate-200 bg-white p-6 text-[#072237]">
        <h2 class="mb-3 text-xl font-extrabold">Latest owners awaiting approval</h2>
        @forelse ($rows as $row)
            <p class="flex flex-wrap justify-between gap-3 border-t py-4"><strong>{{ $row->name }}</strong>{{ $row->country }}</p>
        @empty
            <p>No pending owners.</p>
        @endforelse
    </section>
@endsection
