<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in · DarRif</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @font-face{font-family:DarRifManrope;src:url("{{ asset('entry/body.woff2') }}");font-weight:200 800;font-display:swap}

        body{font-family:DarRifManrope,sans-serif;background:#FCFCFC;color:#072237;margin:0}
        .entry-layout{position:relative;overflow:hidden;height:max(100svh,760px,45vw)}
        .welcome{position:absolute;left:11%;top:48%;transform:translateY(-50%);z-index:1}
        .welcome h1{font:800 clamp(48px,4.85vw,118px)/1.06 DarRifManrope,sans-serif;letter-spacing:-.055em}
        .facade{--wood:url("{{ asset('entry/villa.webp') }}");position:absolute;left:50%;translate:-50%;width:max(100%,1490px);height:100%;background:var(--wood) center/100% 100%}
        .entry-icon{position:absolute;top:14px;left:10px;pointer-events:none;color:#fcfcfc}
        .inscription{position:absolute;left:69.68%;translate:-50% 0;bottom:89%;text-align:center;font-size:clamp(13px,1vw,18px)}
        .inscription strong{display:block;font:800 clamp(21px,1.55vw,40px)/1.35 DarRifManrope,sans-serif;letter-spacing:-.04em}
        .portal{position:absolute;top:18.91%;height:68.12%;width:21.83%;left:58.79%;perspective:1250px;background:#192a23 url("{{ asset('entry/pool.webp') }}") 41% center/cover;box-shadow:inset 0 0 24px #24160388}
        .leaf{position:absolute;inset:-.35px;transform-origin:left center;backface-visibility:hidden;isolation:isolate}
        .leaf:before{content:"";position:absolute;inset:0;z-index:-1;background:var(--wood) 75.21% 59.32% /458.085% 146.8%;background-color:#0e4365;background-blend-mode:luminosity;filter:brightness(.9)}
        .lock{position:absolute;right:1.5%;top:49%;width:5%;aspect-ratio:1;border-radius:100%;background:radial-gradient(circle at 40% 20%,#ffe7ab,#ba8135 40%,#5a3615 64%,#f9cb72 71%,#4e3010 80%);box-shadow:1px 4px 6px #000b}
        .lever{position:absolute;right:19%;top:23%;width:155%;height:46%;border-radius:8px;background:linear-gradient(#c99041,#ffe4a1 25%,#b07a35 58%,#553511 89%,#ffc865);transform-origin:88% 50%;box-shadow:0 4px 5px #0009}

        .entry-form{width:81%;max-width:400px;font-size:13px;color:#FCFCFC;background:linear-gradient(125deg,#153e59ac,#072237cf);backdrop-filter:blur(9px);border:1px solid #fff6;border-radius:15px;padding:clamp(15px,1.25vw,32px);box-shadow:0 12px 24px #07223754;margin-right:7%}
        .entry-form h2{font:800 26px/1.1 DarRifManrope,sans-serif;letter-spacing:-.04em}
        .entry-form input.entry-field{display:block;width:100%;height:44px;padding:0 35px 0 34px;color:#FCFCFC;font:500 16px DarRifManrope,sans-serif;background:#ffffff12;border:1px solid #ffffff59;border-radius:7px}
        .entry-field::placeholder{color:#d1e1eb;font-size:14px}
        .entry-form :focus-visible,.welcome a:focus-visible{outline:3px solid #25CDF7;outline-offset:3px}
        .entry-form a:hover{text-decoration:underline}
        .entry-form [hidden]{display:none}
        .lock{right:2%;top:51%;width:5.5%}
        .lock:before{content:"";position:absolute;inset:-70% -8% -190%;border-radius:50px;background:linear-gradient(90deg,#654016,#f5cd87,#84511f,#d3a95f);box-shadow:2px 3px 4px #0007;z-index:-1}
        .lock{isolation:isolate}
        .lever{width:145%}
        @media(max-width:1250px){.welcome{left:7%}}
        @media(max-width:1000px){
            .facade{left:50%;translate:-69.7%;width:min(441vw,1740px)}
            .entry-layout{height:max(100svh,755px)}
            .inscription{display:none}
            .welcome{top:2%;left:50%;width:100%;text-align:center;transform:translateX(-50%)}
            .welcome h1{font-size:clamp(23px,7.4vw,42px);line-height:1.1}
            .welcome h1 br,.welcome p,.welcome .home-link{display:none}
            .welcome .signup{margin-top:5px;min-height:36px;padding:5px 12px;font-size:13px}
            .entry-form{width:82%;padding:15px}
        }
        @media(max-width:360px){.entry-form{font-size:12px;padding:11px}.options{flex-wrap:wrap}}
    </style>
</head>
<body>
    @include('auth.recovery.unlocked')
<main data-entry class="entry-layout">
    <header class="welcome">
        <a class="home-link mb-6 inline-flex items-center gap-2 text-3xl font-extrabold tracking-tight" href="{{ route('home') }}"><img src="{{ asset('images/logo.png') }}" class="h-10 w-10 rounded-full bg-[#FCFCFC] object-contain" alt=""><span>Dar<span class="text-[#087D9B]">Rif</span></span></a>
        <h1>Welcome. <br>Step inside.</h1>
        <p class="mt-6 text-base font-semibold leading-relaxed lg:text-lg">Open the door to your next stay.<br>Al Hoceima is waiting for you.</p>
        <a class="signup mt-7 inline-flex min-h-12 items-center gap-3 rounded-full bg-[#072237] px-5 text-sm font-bold text-[#FCFCFC] shadow-sm transition hover:bg-[#087D9B]" href="{{ route('register') }}">New here? Create an account <span aria-hidden="true">→</span></a>
    </header>
    <section class="facade" aria-label="Account login">
        <div class="inscription"><strong>Sign in to your space</strong>Enter your details to open the door</div>
        <div class="portal">
            <div class="leaf flex items-center justify-center">
                <div class="lock" aria-hidden="true"><div class="lever"></div></div>
                <form method="POST" action="{{ route('login') }}" class="entry-form" aria-labelledby="entry-title">
                    @csrf
                    <h2 id="entry-title" class="mb-5">Sign in</h2>
                    @if (session('status'))
                        <p class="mb-2 text-center text-xs text-cyan-100">{{ session('status') }}</p>
                    @endif
                    <label for="email" class="mb-2 block font-semibold">Email address</label>
                    <div class="relative">
                        <input name="email" id="email" type="email" autocomplete="username" class="entry-field" required value="{{ old('email') }}" placeholder="you@example.com">
                        <svg class="entry-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="3"/><path d="m3 6 9 7 9-7"/></svg>
                    </div>
                    <label for="password" class="mb-2 mt-4 block font-semibold">Password</label>
                    <div class="relative">
                        <input name="password" id="password" type="password" autocomplete="current-password" class="entry-field" required placeholder="••••••••">
                        <svg class="entry-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="4" y="10" width="16" height="12" rx="3"/><path d="M7 10V7a5 5 0 0 1 10 0v3M12 15v3"/></svg>
                        <button type="button" data-eye hidden class="absolute inset-y-0 right-0 flex w-11 items-center justify-center" aria-label="Show password" aria-pressed="false">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M2 12Q12 -3 22 12Q12 27 2 12Z"/><circle cx="12" cy="12" r="3"/><path data-slash d="M3 3L21 21" opacity="0"/></svg>
                        </button>
                    </div>
                    <div class="options my-2 flex min-h-11 items-center justify-between text-[.92em]">
                        <label class="flex cursor-pointer items-center gap-1.5"><input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-white accent-[#25CDF7]">Remember me</label>
                        <a class="font-bold text-[#65DFFF] underline" href="{{ route('password.request') }}">Forgot password?</a>
                    </div>
                    <p role="alert" class="mb-2 max-h-14 overflow-auto text-sm font-semibold text-red-200">{{ $errors->first() }}</p>
                    <button type="submit" class="flex min-h-12 w-full items-center justify-center gap-3 rounded-full bg-[#25CDF7] text-sm font-extrabold text-[#072237] transition-colors hover:bg-cyan-300 disabled:cursor-wait">
                        <span aria-live="polite">Open door &amp; sign in</span>
                        <svg width="20" height="20" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none" aria-hidden="true"><path d="M3 12h17m-7-7 7 7-7 7"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </section>
</main>
</body>
</html>
