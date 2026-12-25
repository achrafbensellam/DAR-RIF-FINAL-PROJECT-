@extends('layouts.main')
@section('client-bell')
<button type="button" popovertarget="owner-alerts" aria-label="Booking notifications" class="relative grid size-11 place-items-center rounded-full hover:bg-cyan-50">
    <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 17h16l-2-4V9a6 6 0 0 0-12 0v4ZM10 21h4M12 2v1"/></svg>
    <span hidden data-alert-dot class="absolute right-2 top-2 size-2.5 rounded-full border-2 border-white bg-rose-500"></span>
</button>
@endsection

@section('content')
@php
    $links = [
        ['owner.bookings.index','Manage bookings','M3 19V5m0 10h18v4m-18-9h6v5m0-4h10q2 0 2 2v2'],
        ['owner.blocked.index','Availability calendar','M4 5h16v16H4zM4 10h16M8 3v4m8-4v4'],
        ['owner.reviews.index','Guest reviews','M12 2l3 6.4 7 .9-5 4.9 1.3 7L12 18l-6.3 3.2L7 14.2 2 9.3l7-.9Z'],
        ['profile.edit','My profile','M16 7a4 4 0 1 1-8 0 4 4 0 1 1 8 0ZM4 21q0-8 8-8t8 8Z'],
    ];
    $filters = [
        'all'=>['All homes','bg-teal-50 text-teal-700','M3 10l9-8 9 8v11h-7v-7h-4v7H3Z'],
        'live'=>['Published','bg-emerald-50 text-emerald-700','M3 10l9-8 9 8v11H3ZM8 13l3 3 5-6'],
        'pending'=>['In review','bg-amber-50 text-amber-700','M5 3h14M5 21h14M7 3v4l10 10v4M17 3v4L7 17v4'],
        'draft'=>['Drafts','bg-slate-100 text-slate-600','M5 2h9l5 5v15H5ZM14 2v6h5'],
    ];
@endphp
<style>
#owner-alerts{position:fixed;inset:84px max(4vw,calc((100vw - 1280px)/2)) auto auto;margin:0;width:min(92vw,350px)}
#owner-alerts [data-read]{background:#f1f5f9;color:#475569}
#owner-home [data-listing]{padding:0;overflow:hidden;border-radius:16px}
#owner-home [data-listing] img{border-radius:0;aspect-ratio:2/1}
#owner-home [data-listing]>div+div{padding:16px}
#owner-home [data-listing] a{border-radius:10px}
#owner-home [data-listing] a:first-child{background:white;border:1px solid #072237}
#owner-home [data-listing] a:hover{background:#087d9b;color:white}
#owner-home dialog::backdrop{background:#07223788}
</style>
<aside id="owner-alerts" popover data-client="{{ $user->id }}" class="max-h-[65vh] overflow-y-auto rounded-2xl border bg-white p-4 text-[#072237] shadow-xl">
    <h2 class="mb-3 text-lg font-extrabold">Booking requests</h2>
    @forelse($pending as $notice)
        <a data-booking-alert="{{ $notice->id }}" href="{{ route('owner.bookings.index',['status'=>'pending','selected'=>$notice->id,'page'=>intdiv($loop->index,6)+1]) }}#booking-detail" class="mb-2 flex items-center justify-between gap-2 rounded-xl bg-cyan-50 p-3 hover:bg-cyan-100">
            <span class="min-w-0 break-words"><strong>{{ $notice->house->title }}</strong><small class="block">{{ $notice->start_date->format('j M Y') }} – {{ $notice->end_date->format('j M Y') }}</small></span>
            <span hidden data-read-label class="shrink-0 rounded-full bg-white px-2 py-1 text-xs">✓ Read</span>
        </a>
    @empty
        <p>No pending requests.</p>
    @endforelse
</aside>
<div class="bg-[#f3f9fc]">
<section id="owner-home" class="mx-auto w-[92%] max-w-7xl pb-16 pt-6 text-[#072237]">
    <header class="relative isolate grid grid-cols-[auto_minmax(0,1fr)] items-center gap-4 overflow-hidden rounded-2xl bg-[#072237] px-4 py-8 text-white sm:gap-6 sm:px-10 sm:py-14 lg:grid-cols-[auto_minmax(0,1fr)_auto]">
        <img alt="" src="{{ asset('darrif/coast.webp') }}" class="absolute inset-0 -z-20 h-full w-full object-cover">
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#072237] via-[#072237]/60 to-transparent"></div>
        <a href="{{ route('profile.edit') }}#profile-photo" aria-label="Edit profile photo" class="relative grid size-16 place-items-center overflow-hidden rounded-full border-[3px] border-white bg-cyan-100 text-3xl font-bold text-[#072237] sm:size-28">
            {{ mb_strtoupper(mb_substr($user->name,0,1)) }}
            @if($user->photo)
                <img class="absolute inset-0 size-full object-cover" alt="" src="{{ asset('storage/'.ltrim($user->photo,'/')) }}">
            @endif
        </a>
        <div>
            <p class="text-xs font-bold uppercase tracking-widest">Owner dashboard</p>
            <h1 class="mt-2 break-words text-2xl font-extrabold tracking-tight sm:text-5xl">Welcome back,<br>{{ explode(' ',trim($user->name))[0] }}</h1>
        </div>
        <a href="{{ route('owner.houses.create') }}" class="col-span-2 rounded-full bg-white px-6 py-3 text-center font-extrabold text-[#072237] shadow-lg hover:bg-cyan-50 lg:col-span-1">＋ Add a home</a>
    </header>
    @include('owner.houses.notice')
    <nav aria-label="Owner tools" class="mt-5 grid grid-cols-2 rounded-2xl border bg-white p-2 shadow-sm lg:grid-cols-4 lg:divide-x">
        @foreach($links as [$route,$label,$path])
            <a class="flex flex-col items-center justify-center gap-2 p-3 text-center text-sm font-bold hover:text-cyan-700 sm:flex-row sm:text-base" href="{{ route($route) }}">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true"><path d="{{ $path }}"/></svg>{{ $label }}
            </a>
        @endforeach
    </nav>
    <div id="homes" class="mt-5 grid scroll-mt-28 grid-cols-2 gap-3 lg:grid-cols-4">
        @foreach($filters as $key=>[$label,$color,$path])
            <a href="{{ route('owner.dashboard',['status'=>$key]) }}#homes" @if($filter===$key) aria-current="page" @endif
                class="flex flex-col gap-2 rounded-2xl border bg-white p-4 shadow-sm hover:border-teal-600 sm:flex-row sm:items-center sm:gap-4 {{ $filter===$key ? 'border-teal-700 ring-1 ring-teal-700' : 'border-slate-200' }}">
                <span class="grid size-11 place-items-center rounded-xl sm:size-14 {{ $color }}">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true"><path d="{{ $path }}"/></svg>
                </span>
                <span class="text-sm font-semibold"><strong class="block text-3xl font-extrabold">{{ $counts[$key] }}</strong>{{ $label }}</span>
            </a>
        @endforeach
    </div>
    <h2 class="mb-4 mt-8 text-2xl font-extrabold tracking-tight">My homes</h2>
    @include('owner.houses.cards')
    <div id="requests" class="mb-4 mt-8 flex scroll-mt-28 items-center justify-between gap-2">
        <h2 class="text-2xl font-extrabold tracking-tight">Booking requests</h2>
        <a class="shrink-0 font-bold text-teal-700" href="{{ route('owner.bookings.index') }}">View all →</a>
    </div>
    @error('booking') <p role="alert" class="mb-3 rounded-xl bg-rose-50 p-4 text-rose-800">{{ $message }}</p> @enderror
    <div class="divide-y rounded-2xl border bg-white px-4 shadow-sm">
        @forelse($requests as $booking)
            <article class="flex flex-wrap items-center gap-4 py-4">
                <img alt="" class="h-16 w-24 rounded-xl object-cover" src="{{ asset($booking->house->photos->sortBy('position')->first()?->path ?: 'houses/default.jpg') }}">
                <div class="min-w-0 flex-1 break-words">
                    <h3 class="font-extrabold">{{ $booking->house->title }}</h3>
                    <p class="text-sm text-slate-600">{{ $booking->user?->name }}</p>
                </div>
                <p class="w-full text-sm lg:w-auto">{{ $booking->start_date->format('j M Y') }} – {{ $booking->end_date->format('j M Y') }} · {{ $booking->guests }} {{ Str::plural('guest',$booking->guests) }}</p>
                @if($booking->status==='pending')
                    <div class="flex w-full flex-wrap gap-2 lg:ml-6 lg:w-auto">
                        @foreach(['refuse'=>'Decline','confirm'=>'Confirm booking'] as $action=>$label)
                            <div x-data>
                                <button type="button" x-on:click="$refs.review.showModal()" class="min-h-11 rounded-xl border px-3 text-sm font-bold {{ $action==='confirm' ? 'bg-teal-700 text-white hover:bg-teal-800' : 'border-slate-300 hover:bg-rose-50' }}">{{ $label }}</button>
                                <dialog x-ref="review" class="m-auto w-[92%] max-w-md rounded-2xl p-6 text-[#072237]">
                                    <h3 class="text-xl font-bold">{{ $label }}?</h3>
                                    <p class="my-4">{{ $booking->house->title }} · {{ $booking->user?->name }}<br>{{ $booking->start_date->format('j M Y') }} – {{ $booking->end_date->format('j M Y') }}<br>{{ number_format($booking->total,2) }} MAD</p>
                                    <form method="POST" action="{{ route('owner.bookings.'.$action,$booking) }}" class="flex flex-wrap justify-end gap-3">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="from_dashboard" value="1">
                                        <button type="button" class="p-2" x-on:click="$refs.review.close()">Cancel</button>
                                        <button type="submit" class="rounded-xl px-4 py-3 font-bold text-white {{ $action==='confirm' ? 'bg-teal-700' : 'bg-rose-700' }}">{{ $label }}</button>
                                    </form>
                                </dialog>
                            </div>
                        @endforeach
                    </div>
                @elseif($booking->status==='confirmed')
                    <span class="rounded-xl bg-emerald-700 px-5 py-3 font-bold text-white">✓ Booking confirmed</span>
                @else
                    <span class="rounded-xl bg-rose-50 px-5 py-3 font-bold text-rose-800">Booking declined</span>
                @endif
            </article>
        @empty
            <p class="py-6 text-slate-600">No booking requests yet.</p>
        @endforelse
    </div>
</section>
</div>
@endsection
