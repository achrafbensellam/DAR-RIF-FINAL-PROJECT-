@include('admin.users-style')
<style>
#au-list .au-profile[hidden], #au-list [data-confirm]:not([hidden]) ~ .au-basic {display:none!important}
#au-list .au-basic{margin-top:auto}
#au-list .au-basic summary{list-style:none}
</style>
@php
    $base = ['section'=>'users'];
    $cards = [
        ['users','Total users',$totals->accounts,[]],
        ['owners','Clients',$totals->clients,['role'=>'client']],
        ['houses','Owners',$totals->owners,['role'=>'owner']],
        ['ban','Blocked',$totals->blocked,['status'=>'blocked']],
    ];
    $contacts = [
        'Email'=>'M3 5h18v14H3zM3 6l9 7 9-7',
        'Phone'=>'M4 3h5l1 5-3 2q3 5 7 7l2-3 5 1v5Q6 22 3 4z',
        'Country'=>$paths['neighborhoods'],
        'Joined'=>$paths['bookings'],
    ];
    $directoryUrl = route('admin.dashboard',$base);
@endphp
<header class="da-banner relative isolate overflow-hidden rounded-2xl bg-[#072237] text-white">
    <img src="{{ asset('darrif/admin-coast.webp') }}" class="absolute inset-0 -z-20 h-full w-full object-cover" alt="">
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#072237] via-[#072237]/60 to-transparent"></div>
    <h1>Users</h1>
    <p class="mt-1 font-medium sm:text-lg">Manage accounts and access</p>
</header>
<div class="da-stats">
    @foreach($cards as [$icon,$label,$amount,$criteria])
        <a href="{{ route('admin.dashboard',$base+$criteria) }}#au-list" class="da-box da-stat">
            <span class="da-stat-icon">
                <svg aria-hidden="true" viewBox="0 0 24 24">
                    @if($icon==='ban')
                        <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.8"/>
                        <path d="m6 6 12 12" stroke="currentColor" stroke-width="1.8"/>
                    @elseif($icon==='owners')
                        <path d="M16 7a4 4 0 1 1-8 0 4 4 0 1 1 8 0ZM4 21q0-8 8-8t8 8" stroke="currentColor" fill="none" stroke-width="1.8"/>
                    @else
                        <use href="#da-{{ $icon }}"/>
                    @endif
                </svg>
            </span>
            <span><b>{{ number_format($amount) }}</b>{{ $label }}</span>
        </a>
    @endforeach
</div>
@if(session('access_notice'))
    <p class="rounded-xl bg-cyan-50 p-4 font-semibold text-cyan-900" role="status">{{ session('access_notice') }}</p>
@endif
@if($errors->any())
    <p role="alert" class="rounded-xl bg-rose-50 p-4 text-rose-900">{{ $errors->first() }}</p>
@endif
<div id="au-list" class="au-grid" data-users>
    <section class="da-box au-list" aria-label="User directory">
        <form method="GET" action="{{ route('admin.dashboard') }}#au-list" class="au-tools" role="search">
            <input type="hidden" name="section" value="users">
            <div class="au-search">
                <input type="search" aria-label="Search name or email" name="q" value="{{ $search }}" placeholder="Search name or email" maxlength="100">
                <button type="submit" aria-label="Search" title="Search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg>
                </button>
            </div>
            <select name="role" aria-label="Filter by role">
                <option value="">All roles</option>
                @foreach(['client','owner','admin'] as $option)
                    <option value="{{ $option }}" @selected($role===$option)>{{ ucfirst($option) }}</option>
                @endforeach
            </select>
            <select name="status" aria-label="Filter by access status">
                <option value="">All statuses</option>
                @foreach(['active','blocked'] as $option)
                    <option value="{{ $option }}" @selected($status===$option)>{{ ucfirst($option) }}</option>
                @endforeach
            </select>
        </form>
        <p data-live-note class="sr-only" role="status" aria-live="polite"></p>
        <div data-results data-count="{{ $rows->total() }}">
        @if(count($filters)>1)
            <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-sm">
                <span>{{ $rows->total() }} {{ $rows->total()==1?'match':'matches' }}</span>
                <a class="da-link" data-clear href="{{ $directoryUrl }}#au-list">Clear filters ×</a>
            </div>
        @endif
        <div class="au-head au-columns" aria-hidden="true"><span>User</span><span>Role</span><span>Account</span><span></span></div>
        @forelse($rows as $person)
            <a class="au-row au-columns" data-account="{{ $person->id }}"
                href="{{ route('admin.dashboard', $filters + ['page'=>$rows->currentPage(), 'selected'=>$person->id]) }}#au-person-{{ $person->id }}" aria-controls="au-person-{{ $person->id }}"
                aria-expanded="{{ $selected->id===$person->id?'true':'false' }}">
                <div class="au-identity">
                    <span class="da-face" aria-hidden="true">{{ $initial($person->name) }}@if($person->photo)<img src="{{ $avatar($person->photo) }}" alt="">@endif</span>
                    <div class="min-w-0">
                        <strong class="block truncate">{{ $person->name }}</strong>
                        <span class="block truncate text-sm text-slate-600">{{ $person->email }}</span>
                        @include('admin.presence')
                    </div>
                </div>
                <span class="au-role">{{ ucfirst($person->role) }}</span>
                <span class="au-badge {{ $person->is_blocked?'au-red':'' }}">{{ $person->is_blocked?'Blocked':'Active' }}</span>
                <svg class="au-arrow" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 6 6 6-6 6"/></svg>
            </a>
        @empty
            <div class="py-12 text-center">
                <h2>No matching users</h2>
                <a class="da-link mt-3 inline-block" href="{{ $directoryUrl }}">Show all users →</a>
            </div>
        @endforelse
        @if($rows->count())
            <nav class="au-pages" aria-label="Users pagination">
                <span>{{ $rows->firstItem() }}–{{ $rows->lastItem() }} of {{ $rows->total() }}</span>
                <div>
                    @if($rows->previousPageUrl())
                        <a href="{{ $rows->previousPageUrl() }}#au-list" aria-label="Previous page">‹</a>
                    @endif
                    @php $first = max(1,min($rows->currentPage()-1,$rows->lastPage()-2)); @endphp
                    @for($page=$first; $page<=min($rows->lastPage(),$first+2); $page++)
                        <a href="{{ $rows->url($page) }}#au-list" @if($rows->currentPage()===$page) aria-current="page" @endif>{{ $page }}</a>
                    @endfor
                    @if($rows->nextPageUrl())
                        <a href="{{ $rows->nextPageUrl() }}#au-list" aria-label="Next page">›</a>
                    @endif
                </div>
            </nav>
        @endif
        </div>
    </section>
    @if($selected)
        <aside class="da-box au-details" aria-label="Selected account">
            <div class="da-title">
                <h2>User details</h2>
                <button type="button" class="da-square text-2xl" aria-label="Close user details" data-hide-person hidden>×</button>
            </div>
            @foreach($rows as $person)
                @php
                    $block = !$person->is_blocked;
                    $action = $block ? 'Block' : 'Unblock';
                    $info = [
                        'Email'=>$person->email,
                        'Phone'=>$person->phone ?: 'Not provided',
                        'Country'=>$person->country ?: 'Not provided',
                        'Joined'=>$person->created_at ? (new DateTimeImmutable($person->created_at))->format('j M Y') : 'Unknown',
                    ];
                @endphp
                <section tabindex="-1" class="au-profile" @if($person->id != $selected->id) hidden @endif data-profile="{{ $person->id }}" id="au-person-{{ $person->id }}" aria-label="{{ $person->name }}">
                    <div class="au-hero">
                        <span class="da-face" aria-hidden="true">{{ $initial($person->name) }}@if($person->photo)<img src="{{ $avatar($person->photo) }}" alt="">@endif</span>
                        <h3 class="text-2xl font-extrabold tracking-tight">{{ $person->name }}</h3>
                        <span>{{ ucfirst($person->role) }}</span>
                        @include('admin.presence')
                        <span class="au-badge {{ $block?'':'au-red' }}">{{ $block?'Active':'Blocked' }}</span>
                        @if($person->role==='owner' && !$person->is_approved)
                            <p class="text-sm text-amber-800">Owner approval pending</p>
                        @endif
                    </div>
                    <dl>
                        @foreach($info as $label=>$value)
                            <div>
                                <dt><svg viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="1.7" aria-hidden="true"><path d="{{ $contacts[$label] }}"/></svg>{{ $label }}</dt>
                                <dd>{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    @if(in_array($person->role,['owner','client'],true) && $person->id!=$user->id)
                        <button type="button" class="au-action {{ $block?'au-danger':'' }}" data-confirm hidden>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="{{ $block?'m6 6 12 12':'m7 12 3 3 7-7' }}"/>
                            </svg>{{ $action }} user
                        </button>
                        <dialog aria-labelledby="au-title-{{ $person->id }}">
                            <form method="POST" action="{{ route('admin.users.access',$person->id) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="blocked" value="{{ $block?1:0 }}">
                                <h2 id="au-title-{{ $person->id }}">{{ $action }} {{ $person->name }}?</h2>
                                <p class="mt-2 text-sm font-semibold text-slate-600">{{ $person->email }}</p>
                                <p class="my-5">{{ $block ? 'This user will lose account access on their next request. Their data, listings and bookings will stay intact.' : 'This user can sign in again. Owner approval status will stay unchanged.' }}</p>
                                <div class="flex flex-wrap items-center justify-end gap-3">
                                    <button type="button" class="min-h-11 px-3 font-bold" data-cancel autofocus>Cancel</button>
                                    <button type="submit" class="au-action {{ $block?'au-danger':'' }}" name="confirm" value="1">{{ $action }} user</button>
                                </div>
                            </form>
                        </dialog>
                        <details class="au-basic">
                            <summary class="au-action {{ $block?'au-danger':'' }}">{{ $action }} user</summary>
                            <form method="POST" action="{{ route('admin.users.access',$person->id) }}" class="mt-4">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="blocked" value="{{ $block ? 1 : 0 }}">
                                <p class="mb-3 text-sm">{{ $block ? 'Account access will stop on the next request. Bookings will stay intact.' : 'Access will be restored. Owner approval will stay unchanged.' }}</p>
                                <label class="mb-4 flex items-start gap-2">
                                    <input type="checkbox" name="confirm" value="1" class="mt-1" required>
                                    <span>{{ $action }} {{ $person->name }} ({{ $person->email }})</span>
                                </label>
                                <button type="submit" class="au-action w-full {{ $block?'au-danger':'' }}">Confirm</button>
                            </form>
                        </details>
                    @else
                        <p class="mt-auto rounded-xl bg-slate-50 p-4 text-center text-sm font-semibold">Protected administrator account</p>
                    @endif
                </section>
            @endforeach

        </aside>
    @endif
</div>

<script defer src="{{ asset('darrif/users-live.js') }}"></script>
