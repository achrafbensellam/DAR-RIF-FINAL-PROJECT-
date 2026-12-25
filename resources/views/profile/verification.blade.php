<section data-panel="verification" @if ($tab !== 'verification') hidden @endif>
    <h2 tabindex="-1" class="text-2xl font-extrabold tracking-tight md:text-3xl">Owner verification</h2>
    <p class="mt-2 text-slate-600">Confirm your eligibility to host on DarRif.</p>
    @if(!$verified && $user->owner_rejection_reason)
        <div class="mt-6 rounded-2xl bg-rose-50 p-5 text-rose-900">
            <h3 class="font-extrabold">A new document is required</h3>
            <p dir="auto" class="mt-2 whitespace-pre-line break-words">{{ $user->owner_rejection_reason }}</p>
            <p class="mt-3 text-sm">Upload a replacement below to submit your application again.</p>
        </div>
    @else
    <div class="mt-6 rounded-2xl p-5 {{ $verified ? 'bg-emerald-50' : 'bg-amber-50' }}">
        <h3 class="font-extrabold">{{ $verified ? 'Approved' : ($pending ? 'Verification pending' : 'Document required') }}</h3>
        <p class="mt-1 text-sm">{{ $verified ? 'Your owner account is verified.' : ($pending ? 'Your document is under review. You can replace it below.' : 'Upload your proof of ownership to start the review.') }}</p>
    </div>
    @endif
    @if (!$verified && !$user->is_blocked)
        <form class="mt-6 space-y-5" method="POST" enctype="multipart/form-data" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')
            <input type="hidden" name="action" value="proof">
            <div class="rounded-2xl border-2 border-dashed border-slate-300 p-5">
                <label for="proof" class="mb-4 block font-bold">Proof of ownership</label>
                <input required type="file" id="proof" name="proof_document" accept="image/jpeg,image/png,application/pdf">
                <p class="mt-3 text-sm text-slate-600">PDF, JPG or PNG · Maximum 5 MB. Your file is stored privately.</p>
                @error('proof_document')<p role="alert" class="mt-2 text-sm text-rose-700">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="save">{{ $user->owner_rejection_reason ? 'Resubmit for review' : ($pending ? 'Replace document' : 'Submit for review') }}</button>
        </form>
    @endif
</section>

