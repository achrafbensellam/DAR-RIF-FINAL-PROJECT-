<section data-panel="security" @if ($tab !== 'security') hidden @endif>
    <h2 tabindex="-1" class="text-2xl font-extrabold tracking-tight md:text-3xl">Security</h2>
    <p class="mt-1 text-slate-600">Choose a unique password for DarRif.</p>
    <form method="POST" action="{{ route('password.update') }}" class="mt-6 grid gap-5 sm:grid-cols-2">
        @csrf
        @method('PUT')
        @foreach (['current_password'=>'Current password','password'=>'New password','password_confirmation'=>'Confirm new password'] as $key=>$text)
            <label class="min-w-0 text-sm font-extrabold {{ $key === 'current_password' ? 'col-span-full' : '' }}">{{ $text }}
                <input type="password" required name="{{ $key }}" class="field" autocomplete="{{ $key === 'current_password' ? 'current-password' : 'new-password' }}">
                @error($key, 'updatePassword')<span class="mt-1 block font-medium text-rose-700">{{ $message }}</span>@enderror
            </label>
        @endforeach
        <button type="submit" class="save col-span-full justify-self-end">Update password</button>
    </form>
    @if ($user->role !== 'admin')
        <details class="mt-8 rounded-2xl border border-rose-200 p-5" @if ($errors->userDeletion->any()) open @endif>
            <summary class="cursor-pointer font-bold text-rose-700">Delete account</summary>
            <p class="my-3 text-sm">Deletion is permanent. Accounts with homes, bookings or reviews cannot be deleted here.</p>
            <form method="POST" action="{{ route('profile.destroy') }}" class="space-y-4">
                @csrf
                @method('DELETE')
                <label class="block text-sm font-bold">Current password
                    <input type="password" name="password" autocomplete="current-password" required class="field">
                </label>
                <label class="flex items-start gap-2 text-sm"><input type="checkbox" class="mt-1" required name="confirm_delete" value="1">I understand this permanently deletes my account.</label>
                @foreach ($errors->userDeletion->all() as $problem)
                    <p role="alert" class="text-sm text-rose-700">{{ $problem }}</p>
                @endforeach
                <button type="submit" class="min-h-11 rounded-full bg-rose-700 px-5 font-semibold text-white">Permanently delete account</button>
            </form>
        </details>
    @endif
</section>
