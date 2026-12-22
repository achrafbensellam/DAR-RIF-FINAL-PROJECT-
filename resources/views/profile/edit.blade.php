{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}
@extends('layouts.main')

@section('content')
@php
    $owner = $user->role === 'owner';
    $verified = $owner && $user->is_approved;
    $pending = $owner && !$verified && filled($user->proof_document);
    $status = session('status');
    $notices = [
        'profile-updated' => 'Your personal information was saved.',
        'photo-updated' => 'Your profile photo was updated.',
        'password-updated' => 'Your password was updated.',
        'proof-uploaded' => 'Your document was submitted for review.',
        'verification-link-sent' => 'A new verification link was sent to your email.',
    ];
    $buttons = [
        'info' => ['Personal info','M16 8a4 4 0 1 1-8 0 4 4 0 1 1 8 0ZM4 21v-2a5 5 0 0 1 5-5h6a5 5 0 0 1 5 5v2'],
        'security' => ['Security','M5 10h14v11H5zM7 10V7a5 5 0 0 1 10 0v3M12 15v2'],
    ];
    if ($owner) $buttons['verification'] = ['Verification','M12 2 3 6v5c0 5 4 9 9 11 5-2 9-6 9-11V6z'];
    $tab = request('tab', 'info');
    if (!is_string($tab) || !isset($buttons[$tab])) $tab = 'info';
    if ($errors->updatePassword->any() || $errors->userDeletion->any() || $status === 'password-updated') $tab = 'security';
    if ($errors->getBag('default')->any()) $tab = $owner && $errors->has('proof_document') ? 'verification' : 'info';
    $photo = filled($user->photo) ? asset('storage/'.ltrim($user->photo,'/')) : '';
@endphp
<style>
    @font-face{font-family:ProfileManrope;src:url("{{ asset('account/body.woff2') }}");font-weight:200 800;font-display:swap}
    #account-settings{font-family:ProfileManrope,sans-serif;color:#072237}
    #account-settings [hidden]{display:none!important}
    #account-settings [aria-current=page]{background:#dcf8ff;color:#066c84}
    #account-settings :focus-visible{outline:3px solid #087D9B;outline-offset:3px}
    #account-settings .field{display:block;width:100%;min-width:0;margin-top:8px;border:1px solid #b5c5d2;border-radius:11px;padding:11px 14px;background-color:white;font:500 16px/1.5 ProfileManrope,sans-serif;color:#072237}
    #account-settings .save{display:inline-flex;align-items:center;justify-content:center;min-height:46px;padding:10px 26px;border-radius:999px;font-weight:800;background:#25cdf7;color:#072237;cursor:pointer}
    #account-settings .save:hover{background:#64dcfa}
    #account-settings input[type=file]{width:100%;max-width:100%;font-size:14px}
    #account-settings input::file-selector-button{padding:10px 14px;margin-right:10px;border-radius:10px;border:none;color:#072237;background:#dcf8ff;font-weight:700;cursor:pointer}
    @media(max-width:380px){#account-settings .save{padding:10px 16px}}
</style>
<div id="account-settings" class="mx-auto w-[94%] max-w-[1360px] pb-14 pt-5 sm:w-[91%] sm:pt-8" data-profile>
    <header class="relative isolate flex min-h-[164px] flex-col justify-center overflow-hidden rounded-3xl bg-[#072237] px-6 py-9 text-white md:min-h-[205px] md:px-11">
        <img class="absolute inset-0 -z-20 h-full w-full object-cover object-center" src="{{ asset('account/bay.webp') }}" alt="">
        <div class="absolute inset-0 -z-10" style="background:linear-gradient(95deg,#041e34ed 0%,#042e49b3 29%,#02213a10 76%),linear-gradient(0deg,#00162655,transparent 50%)"></div>
        <h1 class="text-3xl font-extrabold tracking-tight md:text-5xl">Account settings</h1>
        <p class="mt-2 font-medium md:text-xl">Manage your profile and security.</p>
        <span class="absolute bottom-5 right-6 hidden items-center gap-2 rounded-full bg-[#072237]/60 px-4 py-2 text-sm font-bold sm:flex">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Al Hoceima, Morocco
        </span>
    </header>
    @if (isset($notices[$status]))
        <p role="status" class="mt-4 rounded-xl bg-cyan-50 px-5 py-3 font-semibold text-cyan-900">{{ $notices[$status] }}</p>
    @endif
    <div class="mt-5 grid gap-5 lg:mt-7 lg:grid-cols-[minmax(265px,28%)_minmax(0,1fr)] lg:gap-6">
        <aside class="min-w-0 rounded-3xl border border-slate-200 bg-white p-4 shadow-sm md:p-6">
            <div class="flex items-center gap-4 lg:flex-col lg:text-center">
                <div class="relative shrink-0">
                    <div class="flex h-20 w-20 items-center justify-center overflow-hidden rounded-full bg-[#072237] text-3xl font-extrabold text-[#25CDF7] lg:h-36 lg:w-36 lg:text-5xl">
                        <span data-initial>{{ mb_strtoupper(mb_substr($user->name,0,1)) }}</span>
                        <img class="absolute inset-0 h-full w-full rounded-full object-cover" data-avatar alt="" @if ($photo) src="{{ $photo }}" @else hidden @endif>
                    </div>
                    <a data-camera href="{{ route('profile.edit', ['tab'=>'info']) }}#profile-photo" aria-label="Change profile photo" class="absolute -bottom-1 -right-1 flex h-11 w-11 items-center justify-center rounded-full border-2 border-white bg-[#072237] text-white hover:bg-[#087D9B]">
                        <svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" fill="none"><path d="M3 7h4l2-3h6l2 3h4v14H3Z" stroke-linejoin="round"/><circle cx="12" cy="13.5" r="4"/></svg>
                    </a>
                </div>
                <div class="min-w-0 max-w-full">
                    <h2 class="break-words text-xl font-extrabold tracking-tight lg:text-2xl">{{ $user->name }}</h2>
                    <span class="mt-2 inline-block rounded-full bg-cyan-100 px-4 py-1 text-sm font-bold capitalize text-cyan-900">{{ $user->role }}</span>
                </div>
            </div>
            <form id="profile-photo" action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-2 text-sm" data-photo-form>
                @csrf
                @method('PATCH')
                <input type="hidden" name="action" value="photo">
                <label for="avatar" class="block font-bold">Choose a profile photo</label>
                <input id="avatar" type="file" required name="photo" accept="image/jpeg,image/png,image/webp">
                <p>JPG, PNG or WebP · Up to 2 MB</p>
                <p data-photo-error role="alert" class="text-rose-700">@error('photo'){{ $message }}@enderror</p>
                <div class="flex flex-wrap gap-3">
                    <button class="save" type="submit">Save photo</button>
                    <button type="reset" class="font-bold">Cancel</button>
                </div>
            </form>
            <nav aria-label="Account settings" class="mt-5 flex flex-wrap gap-1 border-y border-slate-200 py-3 lg:flex-col">
                @foreach ($buttons as $id => $button)
                    <a href="{{ route('profile.edit', ['tab'=>$id]) }}" data-section="{{ $id }}" @if ($tab === $id) aria-current="page" @endif class="inline-flex min-h-11 flex-1 items-center justify-center gap-2 rounded-xl px-2 text-sm font-bold hover:bg-slate-50 sm:px-4 sm:text-base lg:justify-start lg:gap-3">
                        <svg aria-hidden="true" width="21" height="21" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" class="hidden shrink-0 sm:block"><path d="{{ $button[1] }}"/></svg>
                        {{ $button[0] }}
                        @if ($id === 'verification' && !$verified)
                            <span class="h-2 w-2 shrink-0 rounded-full bg-amber-500 lg:ml-auto"></span>
                        @endif
                    </a>
                @endforeach
            </nav>
            <form action="{{ route('logout') }}" method="POST" class="mt-2">
                @csrf
                <button type="submit" class="inline-flex min-h-11 items-center gap-3 px-4 font-bold text-red-700 hover:underline">
                    <svg aria-hidden="true" width="21" height="21" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M10 3H3v18h7M8 12h13m-5-5 5 5-5 5"/></svg>Log out
                </button>
            </form>
        </aside>
        <div class="min-w-0 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
            @include('profile.personal')
            @include('profile.security')
            @if ($owner)
                @include('profile.verification')
            @endif
        </div>
    </div>
</div>
@endsection
