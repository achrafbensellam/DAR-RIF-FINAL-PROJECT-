<div>
    <label class="mb-1.5 block text-sm font-extrabold" for="{{ $name }}">{{ $label }}</label>
    <div class="relative">
        <svg class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2" width="21" height="21" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="1.7" stroke-linejoin="round" aria-hidden="true">
            @if ($name === 'email')
                <rect x="2" y="4" width="20" height="16" rx="3"/><path d="m3 6 9 7 9-7"/>
            @else
                <rect x="4" y="10" width="16" height="12" rx="3"/><path d="M7 10V7a5 5 0 0 1 10 0v3M12 15v3"/>
            @endif
        </svg>
        <input id="{{ $name }}" name="{{ $name }}" required
            @if ($name === 'email')
                type="email" autocomplete="email" value="{{ $value }}" placeholder="you@example.com"
            @else
                type="password" autocomplete="new-password"
            @endif
            @if ($errors->has($name)) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif>
        @if ($name !== 'email')
            <button type="button" data-recovery-eye hidden aria-controls="{{ $name }}" aria-pressed="false" aria-label="Show {{ strtolower($label) }}" class="absolute inset-y-0 right-0 flex w-11 items-center justify-center rounded-xl">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M2 12Q12 -3 22 12Q12 27 2 12Z"/><circle cx="12" cy="12" r="3"/><path data-slash d="M3 3L21 21" opacity="0"/></svg>
            </button>
        @endif
    </div>
    @error($name)
        <p class="mt-1 text-sm font-semibold text-rose-800" id="{{ $name }}-error" role="alert">{{ $message }}</p>
    @enderror
</div>
