<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $sections[$section] }} · DarRif Admin</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    @include('admin.style')
    @auth
        <meta name="presence" content="{{ route('presence.touch') }}" data-token="{{ csrf_token() }}">
    @endauth
</head>
<body id="da" data-darrif-admin data-section="{{ $section }}">
@php
    $paths = [
        'overview'=>'M3 10 12 2l9 8v11h-6v-7H9v7H3Z',
        'users'=>'M4 21v-2q0-5 7-5t7 5v2M15 7a4 4 0 1 1-8 0 4 4 0 1 1 8 0ZM19 4q5 3 0 6m1 5q3 1 3 5',
        'owners'=>'M2 21v-2q0-6 9-5M13 7a4 4 0 1 1-8 0 4 4 0 1 1 8 0ZM13 18l3 3 6-8',
        'houses'=>'M2 11 12 3l10 8M5 9v12h14V9M10 21v-7h4v7',
        'bookings'=>'M3 5h18v16H3zM3 10h18M8 3v4m8-4v4',
        'reviews'=>'M12 2l3 6.4 7 .9-5 4.9 1.3 7L12 18l-6.3 3.2L7 14.2 2 9.3l7-.9Z',
        'neighborhoods'=>'M20 10q0 5-8 12Q4 15 4 10a8 8 0 1 1 16 0ZM15 10a3 3 0 1 1-6 0 3 3 0 1 1 6 0Z',
        'amenities'=>'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z',
        'bell'=>'M4 17h16l-2-4V9a6 6 0 0 0-12 0v4ZM10 21h4M12 2v1',
        'out'=>'M10 4H4v16h6M9 12h13m-5-5 5 5-5 5',
        'external'=>'M10 5H4v15h15v-7M11 13 21 3m-8 0h8v8',
        'menu'=>'M3 5h18M3 12h18M3 19h18',
    ];
    $url = fn($s,$f=null) => route('admin.dashboard',array_filter(['section'=>$s==='overview'?null:$s,'filter'=>$f]));
    $initial = fn($name) => mb_strtoupper(mb_substr(trim((string)$name),0,1)) ?: '?';
    $avatar = fn($path) => asset('storage/'.ltrim($path,'/'));
    $cover = fn($path) => asset($path ?: 'houses/default.jpg');
    $cash = fn($v) => rtrim(rtrim(number_format($v,2,'.',','),'0'),'.').' MAD';
    $firstName = preg_split('/\s+/u',trim($user->name))[0] ?: 'Admin';
@endphp
<svg width="0" height="0" class="absolute" aria-hidden="true">
    <defs>
        @foreach($paths as $key=>$d)
            <symbol id="da-{{ $key }}" viewBox="0 0 24 24"><path d="{{ $d }}" stroke="currentColor" fill="none" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round"/></symbol>
        @endforeach
    </defs>
</svg>
<a class="sr-only focus:not-sr-only" href="#da-content">Skip to content</a>
<div id="da-dock">@include('admin.sidebar')</div>
<dialog id="da-drawer" aria-label="Administration menu"></dialog>
<div class="da-shell">
    <header class="da-top">
        <button type="button" data-menu class="da-mobile da-square" aria-label="Open navigation" aria-expanded="false" aria-controls="da-drawer"><svg><use href="#da-menu"/></svg></button>
        <div class="flex min-w-0 items-center gap-3">
            @if($section !== 'overview')
                <a class="da-back" href="{{ $url('overview') }}" aria-label="Back to overview">
                    <span aria-hidden="true">←</span><b class="hidden sm:inline">Overview</b>
                </a>
            @endif
            <strong class="da-heading truncate">{{ $section === 'overview' ? 'Admin dashboard' : $sections[$section] }}</strong>
        </div>
        <details class="da-popup ml-auto">
            <summary class="da-square" aria-label="Pending approvals, {{ array_sum($waiting) }}"><svg><use href="#da-bell"/></svg>
                @if(array_sum($waiting))<span class="da-dot"></span>@endif
            </summary>
            <div>
                <strong>Pending approvals</strong>
                <a href="{{ $url('owners') }}">Owner applications <b>{{ $waiting['owners'] }}</b></a>
                <a href="{{ $url('houses','pending') }}">House listings <b>{{ $waiting['houses'] }}</b></a>
            </div>
        </details>
        <details class="da-popup">
            <summary aria-label="Account menu">
                <span class="da-face">{{ $initial($user->name) }}@if($user->photo)<img src="{{ $avatar($user->photo) }}" alt="">@endif</span>
                <span class="hidden max-w-36 truncate text-sm sm:block"><b>{{ $firstName }}</b><small class="block text-slate-500">Admin</small></span>
                <span aria-hidden="true">⌄</span>
            </summary>
            <div>
                <a href="{{ route('profile.edit') }}">My profile</a>
                <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit">Log out</button></form>
            </div>
        </details>
    </header>
    <main id="da-content">
        @hasSection('admin-content')
            @yield('admin-content')
        @else
            @include('admin.overview')
        @endif
    </main>
</div>
</body>
</html>
