@if (session('status') === __(\Illuminate\Support\Facades\Password::PASSWORD_RESET))
    <div data-unlocked hidden aria-hidden="true" class="pointer-events-none fixed inset-0 z-[999] items-center justify-center bg-[#072237]/60 p-6 backdrop-blur-sm">
        <div class="w-full max-w-sm rounded-3xl bg-[#FCFCFC] p-7 text-center text-[#072237] shadow-xl">
            @include('auth.recovery.door')
            <p class="mt-4 text-xl font-extrabold">Password updated</p>
            <p class="mt-1 text-sm">Log in with your new password.</p>
        </div>
    </div>
@endif
