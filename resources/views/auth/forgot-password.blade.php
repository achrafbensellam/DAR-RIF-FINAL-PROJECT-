{{-- <x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout> --}}
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="referrer" content="no-referrer">
    <title>Forgot password? · DarRif</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>
        @font-face{font-family:DarRifManrope;src:url("{{ asset('recovery/body.woff2') }}");font-weight:200 800;font-display:swap}
        .recovery{min-height:100vh;min-height:100svh;font-family:DarRifManrope,sans-serif;background:#ead6bf url("{{ asset('recovery/coast.webp') }}") 12% bottom/cover no-repeat}
        .recovery>section{width:100%;max-width:480px;margin-inline:auto}
        .recovery :focus-visible{outline:3px solid #087D9B;outline-offset:3px}
        .recovery [hidden]{display:none}
        .recovery input{display:block;width:100%;min-width:0;height:50px;padding:0 44px;border:1px solid #a6b4bf;border-radius:12px;color:#072237;background:white;font-size:16px}
        .recovery input:focus{border-color:#087D9B}
        .recovery .art{height:clamp(104px,20svh,178px);margin:16px auto}
        .recovery svg [data-motion]{transform-box:fill-box;transform-origin:center}
        @media(max-height:740px){.recovery .art{height:98px;margin:9px auto}}
        @media(max-width:640px){.recovery{background-position:5% bottom}}
    </style>
</head>
<body>
<main class="recovery grid place-items-center overflow-x-hidden px-3 py-6 text-[#072237] sm:px-6 sm:py-10">
    <section class="w-full max-w-[480px] rounded-[28px] bg-[#FCFCFC] px-5 pb-5 pt-6 shadow-[0_18px_60px_#45271033] sm:px-10 sm:pt-8" aria-labelledby="recovery-heading">
        <a href="{{ route('home') }}" class="mx-auto flex w-fit items-center gap-2 text-3xl font-extrabold tracking-tight" aria-label="DarRif home">
            <img src="{{ asset('images/logo.png') }}" alt="" class="h-11 w-11 object-contain">
            <span>Dar<span class="text-[#087D9B]">Rif</span></span>
        </a>
        
    @include('auth.recovery.envelope')
    <h1 id="recovery-heading" class="text-center text-[clamp(24px,5vw,34px)] font-extrabold leading-tight tracking-tight">Forgot password?</h1>
    <p class="mx-auto mt-3 max-w-[350px] text-center text-base leading-relaxed text-slate-600">Enter your email and we’ll send you a link to reset your password.</p>
    @if (session('status'))
        <p data-mail-sent role="status" class="mt-4 rounded-xl bg-cyan-50 p-3 text-center text-sm font-semibold text-cyan-900">{{ session('status') }}</p>
    @endif
    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5">
        @csrf
        @include('auth.recovery.field', ['name'=>'email','label'=>'Email address','value'=>old('email')])
        @include('auth.recovery.submit', ['caption'=>'Send reset link'])
    </form>

        <a href="{{ route('login') }}" class="mt-3 inline-flex min-h-11 items-center gap-2 text-sm font-extrabold text-[#087D9B] hover:underline">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 12H3m7-7-7 7 7 7"/></svg>
            Back to login
        </a>
    </section>
</main>
</body>
</html>

