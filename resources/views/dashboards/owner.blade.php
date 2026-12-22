@extends('layouts.main')
@section('content')
    @include('dashboards.overview')
    <section id="homes" class="mx-auto mb-12 w-[92%] max-w-[1280px] scroll-mt-28 rounded-2xl border border-slate-200 bg-white p-6 text-[#072237]">
        @if (!$user->is_approved)
            <p class="mb-5 rounded-xl bg-amber-50 p-4">Owner approval required. <a class="font-bold underline" href="{{ route('profile.edit', ['tab'=>'verification']) }}">Check verification</a></p>
        @endif
        <h2 class="mb-3 text-xl font-extrabold">My latest homes</h2>
        @forelse ($rows as $row)
            <p class="flex flex-wrap justify-between gap-3 border-t py-4"><strong>{{ $row->title }}</strong>{{ !$row->is_approved ? 'Pending approval' : ($row->is_published ? 'Published' : 'Unpublished') }}</p>
        @empty
            <p>You have no listings yet.</p>
        @endforelse
    </section>
@endsection
