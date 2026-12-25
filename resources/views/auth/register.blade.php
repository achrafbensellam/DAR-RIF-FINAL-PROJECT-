<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create your account · DarRif</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @font-face{font-family:DarRifManrope;src:url("{{ asset('signup/body.woff2') }}");font-weight:200 800;font-display:swap}
        #signup{font-family:DarRifManrope,sans-serif;color:#072237;background:#fcfcfc}
        #signup :focus-visible{outline:3px solid #087D9B;outline-offset:3px}
        #signup .photo{position:relative;width:100%;height:clamp(218px,71vw,510px);overflow:hidden;background:#072237}
        #signup .scene{position:absolute;width:max(153%,390px);aspect-ratio:1672/941;left:50%;top:50%;transform:translate(-32.18%,-42%);transform-origin:32.18% 47.6%}
        #signup .field{display:block;width:100%;min-width:0;background:white;color:#072237;border:1px solid #adb9c3;border-radius:10px;height:46px;margin-top:6px;padding:0 12px;font:500 16px DarRifManrope,sans-serif}
        #signup .field[aria-invalid=true]{border-color:#be123c}
        #signup .secret .field{padding-right:44px}
        #signup .label{display:block;min-width:0;font-size:14px;font-weight:800}
        #signup [hidden]{display:none}
        #signup .errors:empty{display:none}
        #signup .role-box{border:1px solid #b6c2ca}
        #signup input:checked+.role-box{background:#dff8fe;border-color:#25cdf7;box-shadow:inset 0 0 0 1px #25cdf7}
        #signup input:focus-visible+.role-box{outline:3px solid #087d9b;outline-offset:3px}
        #signup input:checked+.role-box .check{visibility:visible}
        #signup .check{visibility:hidden}
        @media(min-width:1000px){
            #signup{display:grid;align-items:center;justify-items:end;min-height:100svh;padding:clamp(20px,3vw,65px)}
            #signup .photo{position:absolute;inset:0;height:100%}
            #signup .scene{width:max(100%,1330px);height:100%;left:30%;transform:translate(-30%,-50%)}
            #signup .card{width:clamp(448px,40vw,670px);padding:clamp(24px,2.4vw,48px)}
        }
        @media(min-width:1000px) and (max-width:1199px){
            #signup .scene{left:25%;width:112%}
        }
        @media(min-width:1000px) and (max-height:825px){
            #signup .card{padding:20px 28px}
            #signup .form-grid{row-gap:11px}
            #signup .heading{margin:12px 0;font-size:30px}
        }
    </style>
</head>
<body>
<main id="signup" class="relative isolate overflow-hidden" data-signup>
    <div class="photo" aria-hidden="true">
        <div class="scene">
            <img src="{{ asset('signup/keys.webp') }}" alt="" fetchpriority="high" class="absolute inset-0 h-full w-full">
            <svg class="absolute inset-0 h-full w-full" viewBox="0 0 1672 941" preserveAspectRatio="none" fill="none">
                <defs>
                    <linearGradient id="silver" x2="98%" y2="9%">
                        <stop stop-color="#555e63"/><stop offset=".12" stop-color="#f6f8f9"/><stop offset=".32" stop-color="#979fa4"/><stop offset=".62" stop-color="#f6f8f9"/><stop offset=".88" stop-color="#555e63"/><stop offset="1" stop-color="#979fa4"/>
                    </linearGradient>
                    <linearGradient id="brass" x2="98%" y2="9%">
                        <stop stop-color="#72512c"/><stop offset=".12" stop-color="#ffedb8"/><stop offset=".32" stop-color="#c58d46"/><stop offset=".62" stop-color="#ffedb8"/><stop offset=".88" stop-color="#72512c"/><stop offset="1" stop-color="#c58d46"/>
                    </linearGradient>
                    <g id="key-brass">
                        <path fill="url(#brass)" stroke="#392c20" stroke-width=".55" fill-rule="evenodd" d="M-9 0Q0 -7 9 0L10 7 4 14 5 16H3.4V22L1 25 3.4 28 2 30 3.4 33 1 36 3.4 40L0 44 -3.6 40V16H-5L-4 14 -10 7Z M-3 2a3 1.9 0 1 0 6 0a3 1.9 0 1 0 -6 0"/>
                        <path stroke="#332515" opacity=".55" d="M-2 16v24M-6 6H6M-5 8H5M-4 10H4"/>
                        <path stroke="#fff" opacity=".68" stroke-width=".7" d="M-1 17v23M-6 5H6M-5 7H5M-4 9H4"/>
                    </g>
                    <g id="key-silver">
                        <path fill="url(#silver)" stroke="#392c20" stroke-width=".55" fill-rule="evenodd" d="M-9 0Q0 -7 9 0L10 7 4 14 5 16H3.4V22L.4 26 3.4 30 1 35 3.4 38V40L0 44 -3.6 40V16H-5L-4 14 -10 7Z M-3 2a3 1.9 0 1 0 6 0a3 1.9 0 1 0 -6 0"/>
                        <path stroke="#332515" opacity=".55" d="M-2 16v24M-6 6H6M-5 8H5M-4 10H4"/>
                        <path stroke="#fff" opacity=".68" stroke-width=".7" d="M-1 17v23M-6 5H6M-5 7H5M-4 9H4"/>
                    </g>
                </defs>
                <ellipse data-shadow cx="540" cy="451" rx="26" ry="3" fill="#56280e" opacity=".05"/>
                <g data-keys transform="translate(538 357)" style="filter:drop-shadow(1px 2px 1px #25190e66)">
                    <ellipse cx="0" cy="10" rx="7" ry="10" stroke="url(#silver)" stroke-width="2.5"/>
                    <g data-back transform="translate(-3 18) rotate(14)"><use href="#key-brass"/></g>
                    <g data-front transform="translate(3 18) rotate(-14)"><use href="#key-silver"/></g>
                    <path d="M-6 15Q0 26 6 15" stroke="url(#silver)" stroke-width="2"/>
                </g>
            </svg>
        </div>
    </div>
    <section class="card relative z-10 mx-auto -mt-5 w-full max-w-[680px] rounded-3xl bg-[#fcfcfc] px-5 py-7 sm:px-10 min-[1000px]:m-0 min-[1000px]:shadow-2xl" aria-labelledby="register-title">
        <a href="{{ route('home') }}" class="mx-auto flex w-fit items-center gap-2 text-3xl font-extrabold tracking-tight" aria-label="DarRif home">
            <img src="{{ asset('images/logo.png') }}" alt="" class="h-11 w-11 object-contain">
            <span>Dar<span class="text-[#087D9B]">Rif</span></span>
        </a>
        <h1 id="register-title" class="heading my-5 text-center text-[clamp(23px,3vw,40px)] font-extrabold leading-tight tracking-tight">Create your account</h1>
        <form method="POST" action="{{ route('register') }}" class="form-grid grid grid-cols-1 gap-4 sm:grid-cols-2">
            @csrf
            <fieldset class="col-span-full min-w-0">
                <legend class="mb-3 w-full text-center font-semibold">How will you use DarRif?</legend>
                <div class="grid grid-cols-2 gap-3">
                    @foreach (['client' => 'Client', 'owner' => 'Owner'] as $role => $title)
                        <label class="cursor-pointer">
                            <input class="sr-only" type="radio" name="role" value="{{ $role }}" required @checked(old('role','client') === $role)>
                            <span class="role-box flex min-h-14 items-center gap-2 rounded-xl px-2 font-extrabold sm:px-4 sm:text-lg">
                                <svg width="23" height="23" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true">
                                    <path d="{{ $role === 'client' ? 'M3 7h18v14H3zM9 7V4h6v3M7 7v14M17 7v14' : 'M2 11 12 2l10 9v10h-7v-8H9v8H2z' }}"/>
                                </svg>
                                {{ $title }}
                                <span class="check ml-auto flex h-5 w-5 items-center justify-center rounded-full bg-[#087D9B] text-xs text-white" aria-hidden="true">✓</span>
                            </span>
                        </label>
                    @endforeach
                </div>
            </fieldset>
            <label class="label col-span-full">Full name
                <input class="field" name="name" autocomplete="name" maxlength="255" value="{{ old('name') }}" required>
            </label>
            <label class="label col-span-full">Email address
                <input class="field" type="email" name="email" autocomplete="email" maxlength="255" value="{{ old('email') }}" required>
            </label>
            <label class="label">Phone number
                <input class="field" type="tel" name="phone" autocomplete="tel" placeholder="+212612345678" maxlength="16" value="{{ old('phone') }}" required>
            </label>
            <label class="label">Country
                <input class="field" name="country" autocomplete="country-name" maxlength="100" list="countries" value="{{ old('country','Morocco') }}" required>
                <datalist id="countries">
                    <option value="Morocco"></option><option value="Spain"></option><option value="France"></option><option value="Belgium"></option><option value="Netherlands"></option><option value="Germany"></option>
                </datalist>
            </label>
            @foreach (['password' => 'Password', 'password_confirmation' => 'Confirm password'] as $field => $label)
                <div class="secret min-w-0">
                    <label for="{{ $field }}" class="label">{{ $label }}</label>
                    <div class="relative">
                        <input id="{{ $field }}" name="{{ $field }}" type="password" autocomplete="new-password" class="field" required minlength="8">
                        <button type="button" data-toggle hidden class="absolute inset-y-0 right-0 flex w-11 items-center justify-center" aria-label="Show {{ $label }}" aria-pressed="false">
                            <svg width="20" height="20" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="1.8" aria-hidden="true"><path d="M2 12Q12 -3 22 12Q12 27 2 12Z"/><circle cx="12" cy="12" r="3"/><path data-line d="M3 3L21 21" opacity="0"/></svg>
                        </button>
                    </div>
                </div>
            @endforeach
            <div class="errors col-span-full text-sm font-semibold text-rose-800" role="alert" tabindex="-1">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
            <button type="submit" class="col-span-full mt-1 flex min-h-[52px] w-full items-center justify-center gap-3 rounded-full bg-[#25CDF7] text-lg font-extrabold transition hover:bg-cyan-300 disabled:cursor-wait">
                <span aria-live="polite">Create account</span>
                <svg width="22" height="22" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none" aria-hidden="true"><path d="M3 12h17m-7-7 7 7-7 7"/></svg>
            </button>
            <p class="col-span-full text-center text-sm font-medium sm:text-base">Already have an account? <a href="{{ route('login') }}" class="font-extrabold text-[#087D9B] hover:underline">Log in</a></p>
        </form>
    </section>
    <p data-success hidden role="status" class="fixed bottom-8 left-1/2 z-30 w-max max-w-[92vw] -translate-x-1/2 rounded-2xl bg-[#072237] px-6 py-4 text-center font-bold text-white shadow-xl">Welcome to DarRif!</p>
</main>
</body>
</html>
