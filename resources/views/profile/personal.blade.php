<section data-panel="info" @if ($tab !== 'info') hidden @endif>
    <h2 tabindex="-1" class="text-2xl font-extrabold tracking-tight md:text-3xl">Personal information</h2>
    <p class="mt-1 text-slate-600">Update your contact details.</p>
    <form method="POST" action="{{ route('profile.update') }}" class="mt-7" data-personal>
        @csrf
        @method('PATCH')
        <input type="hidden" name="action" value="info">
        <div class="grid gap-5 sm:grid-cols-2">
            @foreach (['name'=>['Full name','text','name'],'email'=>['Email address','email','email'],'phone'=>['Phone number','tel','tel'],'country'=>['Country','text','country-name']] as $key=>$input)
                <label class="min-w-0 text-sm font-extrabold">{{ $input[0] }}
                    <input class="field" type="{{ $input[1] }}" name="{{ $key }}" autocomplete="{{ $input[2] }}" required value="{{ old($key, $user->$key) }}"
                        @if ($key === 'country') list="profile-countries" maxlength="100" @endif
                        @if ($key === 'phone') placeholder="+212612345678" @endif
                        @if ($key === 'email') data-original="{{ $user->email }}" @endif>
                    @error($key)<span class="mt-1 block font-medium text-rose-700">{{ $message }}</span>@enderror
                </label>
            @endforeach
        </div>
        <datalist id="profile-countries"><option value="Morocco"></option><option value="France"></option><option value="Spain"></option><option value="Netherlands"></option><option value="Belgium"></option><option value="Germany"></option></datalist>
        <label data-email-auth class="mt-5 block text-sm font-bold">Current password (only for email changes)
            <input class="field" type="password" name="current_password" autocomplete="current-password">
            @error('current_password')<span class="text-rose-700">{{ $message }}</span>@enderror
        </label>
        @if ($owner)
            <div class="mt-7 flex flex-wrap items-center gap-3 rounded-2xl p-4 {{ $verified ? 'bg-emerald-50' : 'bg-amber-50' }}">
                <svg aria-hidden="true" width="35" height="35" viewBox="0 0 24 24" fill="none" stroke-width="1.6" stroke="currentColor" class="{{ $verified ? 'text-emerald-700' : 'text-amber-700' }}"><path d="M12 2 3 6v5c0 5 4 9 9 11 5-2 9-6 9-11V6z"/><path d="{{ $verified ? 'M8 12l3 3 5-6' : 'M12 7v5l3 2' }}"/></svg>
                <div class="min-w-[150px] flex-1">
                    <h3 class="font-extrabold">{{ $verified ? 'Owner verified' : ($pending ? 'Verification pending' : 'Verify your account') }}</h3>
                    <p class="text-sm">{{ $verified ? 'Your account has been approved.' : ($pending ? 'Your document is under review.' : 'Upload a document for review.') }}</p>
                </div>
                <a data-section="verification" href="{{ route('profile.edit', ['tab'=>'verification']) }}" class="py-2 text-sm font-extrabold text-[#087D9B] hover:underline">View details</a>
            </div>
        @endif
        <div class="mt-7 flex flex-wrap items-center justify-end gap-5 border-t border-slate-200 pt-5">
            <a href="{{ route('profile.edit') }}" class="py-3 font-bold hover:underline">Cancel</a>
            <button class="save" type="submit">Save changes</button>
        </div>
    </form>
    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
        <form class="mt-4" method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button class="font-bold text-[#087D9B] underline">Resend email verification</button>
        </form>
    @endif
</section>
