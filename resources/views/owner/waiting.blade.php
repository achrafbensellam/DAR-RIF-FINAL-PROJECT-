@extends('layouts.main')

@section('content')
    @php($submitted = filled($user->proof_document))
    <section class="mx-auto max-w-3xl px-4 py-8 text-[#072237] sm:px-7 lg:py-14">
        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-[#FCFCFC] shadow-sm">
            <div class="relative isolate flex min-h-[165px] items-end bg-[#072237] p-6 sm:p-9">
                <img src="{{ asset('account/bay.webp') }}" class="absolute inset-0 -z-20 h-full w-full object-cover" alt="">
                <div class="absolute inset-0 -z-10 bg-[#072237]/60"></div>
                <div class="text-white">
                    <p class="mb-2 text-xs font-bold uppercase tracking-widest">DarRif · Owner verification</p>
                    <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl">{{ $user->owner_rejection_reason ? 'Document needs attention' : ($submitted ? 'Waiting for approval' : 'Verify your owner account') }}</h1>
                </div>
            </div>
            <div class="p-6 sm:p-9">
                <div class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-4 py-2 text-sm font-bold text-amber-900">
                    <svg aria-hidden="true" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 6v6l4 2"/></svg>
                    {{ $user->owner_rejection_reason ? 'Rejected' : ($submitted ? 'Document submitted' : 'Document required') }}
                </div>
                <h2 class="mt-6 break-words text-xl font-extrabold">Hello, {{ $user->name }}</h2>
                <p class="mt-3 leading-7 text-slate-600">
                    @if ($user->owner_rejection_reason)
                        <strong>Reason for rejection</strong>
                        <span class="block whitespace-pre-line break-words" dir="auto">{{ $user->owner_rejection_reason }}</span>
                        Submit a new document from your profile to request another review.
                    @elseif ($submitted)
                        Your document is awaiting review. Once approved, you can open your dashboard and manage your homes.
                    @else
                        Upload your proof of ownership in your profile. You can manage your homes once an administrator approves your account.
                    @endif
                </p>
                <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('profile.edit', ['tab'=>'verification']) }}" class="rounded-full bg-[#25CDF7] px-6 py-3 text-center font-extrabold hover:bg-cyan-300">{{ $user->owner_rejection_reason ? 'Resubmit document' : ($submitted ? 'View verification' : 'Upload document') }}</a>
                    <a href="{{ route('owner.dashboard') }}" class="rounded-full border border-slate-300 px-6 py-3 text-center font-bold hover:bg-slate-100">Check status</a>
                </div>
                <a class="mt-5 inline-block py-2 text-sm font-bold text-[#087D9B] underline" href="{{ route('home') }}">Back to home</a>
            </div>
        </div>
    </section>
@endsection
