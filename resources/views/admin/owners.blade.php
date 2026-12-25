@include('admin.owner-style')
<header class="da-banner relative isolate overflow-hidden rounded-2xl bg-[#072237] text-white">
    <img src="{{ asset('darrif/admin-coast.webp') }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover">
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#072237] via-[#072237]/60 to-transparent"></div>
    <h1>Owner approvals</h1>
    <p class="mt-1 font-medium sm:text-lg">Review documents and verify owners</p>
</header>
@if(session('owner_notice'))
    <p class="rounded-xl bg-emerald-50 p-4 font-bold text-emerald-900" role="status">{{ session('owner_notice') }}</p>
@endif
@if($errors->any())
    <p class="rounded-xl bg-rose-50 p-4 text-rose-900" role="alert">{{ $errors->first() }}</p>
@endif
<div id="oa-work" data-approvals>
    <section class="da-box">
        <div class="da-title">
            <h2>Applications</h2>
            <span class="da-count">{{ $counts['pending'] }} pending</span>
        </div>
        <form role="search" class="oa-search" action="{{ route('admin.dashboard') }}#oa-work" method="GET">
            <input type="hidden" name="section" value="owners">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <input type="search" maxlength="100" name="q" value="{{ $search }}" placeholder="Search name or email" aria-label="Search name or email in this tab">
            <button type="submit" aria-label="Search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg>
            </button>
        </form>
        <p role="status" data-note class="sr-only"></p>
        <div data-results data-total="{{ $owners->total() }}">
            <nav aria-label="Application status" class="oa-tabs">
                @foreach($tabs as $key=>$label)
                    @if($key!=='missing')
                        <a href="{{ route('admin.dashboard',array_merge($filters,['tab'=>$key])) }}#oa-work" @if($tab===$key) aria-current="page" @endif>{{ $label }}</a>
                    @endif
                @endforeach
            </nav>
            @if($tab==='missing')
                <h3 class="my-4 font-extrabold">Awaiting documents · {{ $counts['missing'] }}</h3>
            @endif
            @if($search!=='')
                <div class="da-title text-sm"><span>{{ $owners->total() }} results</span><a class="da-link" href="{{ route('admin.dashboard',['section'=>'owners','tab'=>$tab]) }}#oa-work">Clear search ×</a></div>
            @endif
            @forelse($owners as $person)
                @php
                    $date = in_array($tab,['approved','rejected']) ? $person->owner_reviewed_at : $person->owner_submitted_at;
                @endphp
                <a class="oa-person" href="{{ route('admin.dashboard',$filters+['page'=>$owners->currentPage(),'owner'=>$person->id]) }}#oa-detail"
                    @if($selected->id===$person->id) aria-current="true" @endif>
                    <span class="da-face">{{ $initial($person->name) }}@if($person->photo)<img src="{{ $avatar($person->photo) }}" alt="">@endif</span>
                    <div class="min-w-0 flex-1">
                        <b class="block truncate">{{ $person->name }}</b>
                        <span class="text-sm text-slate-600">{{ $date ? (new DateTimeImmutable($date))->format('j M Y') : ($tab==='missing'?'No file uploaded':'Date unavailable') }}</span>
                    </div>
                    <svg viewBox="0 0 24 24" class="text-[#087D9B]" stroke="currentColor" stroke-width="1.8" fill="none" aria-hidden="true"><path d="M5 3h9l5 5v13H5zM14 3v6h5M9 13h6m-6 4h4"/></svg>
                    <span aria-hidden="true" class="text-xl">›</span>
                </a>
            @empty
                <p class="da-empty">{{ $search!=='' ? 'No matches in this tab.' : 'No applications in this tab.' }}</p>
            @endforelse
            @if($owners->hasPages() || $owners->currentPage()>1)
                <nav class="da-title" aria-label="Applications pagination">
                    @if($owners->previousPageUrl())<a class="da-link" href="{{ $owners->previousPageUrl() }}">← Previous</a>@endif
                    @if($owners->nextPageUrl())<a class="da-link" href="{{ $owners->nextPageUrl() }}">Next →</a>@endif
                </nav>
            @endif
            @if($tab!=='missing')
                <a class="oa-missing" href="{{ route('admin.dashboard',array_merge($filters,['tab'=>'missing'])) }}#oa-work">Awaiting documents <span class="da-count">{{ $counts['missing'] }}</span> →</a>
                @foreach($missing as $person)
                    <a class="oa-person" href="{{ route('admin.dashboard',['section'=>'owners','tab'=>'missing','owner'=>$person->id]) }}#oa-detail">
                        <span class="da-face">{{ $initial($person->name) }}@if($person->photo)<img src="{{ $avatar($person->photo) }}" alt="">@endif</span>
                        <div class="min-w-0 flex-1"><b class="block truncate">{{ $person->name }}</b><span class="text-sm text-slate-500">No file uploaded</span></div>
                        <span aria-hidden="true">›</span>
                    </a>
                @endforeach
            @endif
        </div>
    </section>
    <section class="da-box" id="oa-detail">
        <div class="da-title">
            <h2>Application details</h2>
            @if($selected)<span class="da-status" data-state="{{ ['approved'=>'confirmed','pending'=>'pending','rejected'=>'refused','missing'=>'missing'][$tab] }}">{{ $tabs[$tab] }}</span>@endif
        </div>
        @if($selected)
            <div class="oa-summary">
                <span class="da-face">{{ $initial($selected->name) }}@if($selected->photo)<img src="{{ $avatar($selected->photo) }}" alt="">@endif</span>
                <div class="min-w-0">
                    <h3 class="text-xl font-extrabold tracking-tight">{{ $selected->name }}</h3>
                    <p class="text-sm text-slate-600">{{ $selected->email }}</p>
                    <p class="text-sm text-slate-600">{{ $selected->country }}</p>
                </div>
            </div>
            @if($selected->owner_rejection_reason)
                <div class="my-3 rounded-xl bg-rose-50 p-4 text-rose-900">
                    <strong>Reason shared with the owner</strong>
                    <p class="mt-1 whitespace-pre-line" dir="auto">{{ $selected->owner_rejection_reason }}</p>
                </div>
            @endif
            @if($format)
                @php
                    $src = route('admin.owners.document',['owner'=>$selected->id,'version'=>$version]);
                @endphp
                <div class="da-title">
                    <strong class="flex items-center gap-2">
                        <svg viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="1.7" aria-hidden="true"><rect x="4" y="10" width="16" height="12" rx="2"/><path d="M7 10V7a5 5 0 0 1 10 0v3M12 14v4"/></svg>
                        Proof document
                    </strong>
                    <a class="da-link" href="{{ $src }}" data-expand target="_blank" rel="noopener noreferrer">Full screen ↗</a>
                </div>
                <div class="oa-viewer">
                    @if($format==='pdf')
                        <iframe title="Private proof document" src="{{ $src }}#view=FitH" referrerpolicy="no-referrer"></iframe>
                    @else
                        <img alt="Proof submitted by {{ $selected->name }}" src="{{ $src }}">
                    @endif
                    <button type="button" class="oa-exit" hidden>Exit full screen ×</button>
                </div>
                <div class="da-title text-sm">
                    <span>proof.{{ $format }}</span>
                    <a class="da-link" href="{{ $src }}" target="_blank" rel="noopener noreferrer">Open in new tab ↗</a>
                </div>
            @else
                <p class="oa-blank">{{ $tab==='missing' ? 'No document uploaded yet. The owner can submit one from their profile.' : 'No readable document is available for this account.' }}</p>
            @endif
            @if($canDecide)
                <div class="oa-actions">
                    @foreach(['reject'=>'Reject','approve'=>'Approve owner'] as $action=>$text)
                        <details class="oa-choice" data-action="{{ $action }}">
                            @if($action==='approve' && !$format)
                                <summary class="oa-btn" aria-disabled="true">Approval unavailable</summary>
                            @else
                                <summary class="oa-btn">{{ $action==='approve'?'✓':'×' }} {{ $text }}</summary>
                                <form action="{{ route('admin.owners.decide',$selected->id) }}" method="POST" class="oa-form">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="version" value="{{ $version }}">
                                    <input type="hidden" name="decision" value="{{ $action }}">
                                    <h3 class="text-xl font-extrabold">{{ $text }}?</h3>
                                    <p class="my-3 font-bold">{{ $selected->name }} · {{ $selected->email }}</p>
                                    @if($action==='reject')
                                        <label class="block text-sm font-bold" for="oa-reason">Reason visible to the owner</label>
                                        <textarea required rows="4" maxlength="600" name="reason" id="oa-reason" dir="auto" placeholder="Explain what needs to change. Do not include ID numbers."></textarea>
                                    @else
                                        <p class="text-sm text-slate-600">This grants access to the owner dashboard. Each home still needs separate approval.</p>
                                    @endif
                                    <label class="my-4 flex items-start gap-2 text-sm">
                                        <input type="checkbox" name="confirm" value="1" required class="mt-1">
                                        {{ $action==='approve'?'I reviewed the document and confirm approval.':'I confirm rejection and the owner can resubmit.' }}
                                    </label>
                                    <div class="flex flex-wrap items-center justify-end gap-4">
                                        <button type="button" class="min-h-11 font-bold" hidden data-cancel>Cancel</button>
                                        <button type="submit" class="oa-btn">Confirm {{ $action==='approve'?'approval':'rejection' }}</button>
                                    </div>
                                </form>
                            @endif
                        </details>
                    @endforeach
                </div>
                <dialog aria-label="Confirm decision"></dialog>
            @endif
        @else
            <p class="oa-blank">Select an application to see its details.</p>
        @endif
    </section>
</div>
