@if($section==='overview')
    <header class="da-banner relative isolate overflow-hidden rounded-2xl bg-[#072237] text-white">
        <img src="{{ asset('darrif/admin-coast.webp') }}" class="absolute inset-0 -z-20 h-full w-full object-cover" alt="">
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#072237] via-[#072237]/60 to-transparent"></div>
        <h1>Welcome back, {{ $firstName }}</h1>
        <p class="mt-1 font-medium sm:text-lg">@if(array_sum($waiting) === 0)
                All approval requests have been reviewed.
            @elseif(array_sum($waiting) === 1)
                1 approval needs your attention.
            @else
                {{ array_sum($waiting) }} approvals need your attention.
            @endif</p>
    </header>
    <div class="da-stats">
        @foreach($stats as $key=>[$title,$amount])
            <a class="da-box da-stat" href="{{ $url($key,$key==='houses'?'live':null) }}">
                <span class="da-stat-icon"><svg aria-hidden="true"><use href="#da-{{ $key }}"/></svg></span>
                <span>{{ $title }}<b>{{ number_format($amount) }}</b></span>
            </a>
        @endforeach
    </div>
    <div class="da-middle">
        <section class="da-box">
            <div class="da-title">
                <h2>Pending approvals</h2>
                <a class="da-link" data-more href="{{ $queue==='owners'?$url('owners'):$url('houses','pending') }}">View all →</a>
            </div>
            <nav aria-label="Approval queue" class="da-tabs">
                @foreach(['owners'=>'Owners','houses'=>'Houses'] as $key=>$label)
                    <a href="{{ route('admin.dashboard',['queue'=>$key]) }}" data-tab="{{ $key }}"
                       data-list="{{ $url($key,$key==='houses'?'pending':null) }}"
                       aria-controls="da-panel-{{ $key }}" @if($queue===$key) aria-current="true" @endif>
                        {{ $label }} <span class="da-count">{{ $waiting[$key] }}</span>
                    </a>
                @endforeach
            </nav>
            @foreach($requests as $kind=>$items)
                <div id="da-panel-{{ $kind }}" data-panel="{{ $kind }}" @if($kind!==$queue) hidden @endif>
                    @forelse($items as $row)
                        <div class="da-person">
                            @if($kind==='owners')
                                <span class="da-face">{{ $initial($row->name) }}@if($row->photo)<img alt="" src="{{ $avatar($row->photo) }}">@endif</span>
                            @else
                                <img class="da-thumb" src="{{ $cover($row->cover) }}" alt="" data-fallback="{{ $cover(null) }}">
                            @endif
                            <div class="min-w-0 flex-1">
                                <b class="block truncate">{{ $kind==='owners'?$row->name:$row->title }}</b>
                                <span class="block truncate text-sm text-slate-600">{{ $kind==='owners'?($row->submitted?'Proof submitted':'Awaiting ID'):$row->name }}</span>
                            </div>
                            <a class="da-button" href="{{ $kind==='owners' ? route('admin.dashboard',['section'=>'owners','owner'=>$row->id]).'#oa-detail' : route('admin.dashboard',['section'=>'houses','filter'=>'pending','house'=>$row->id]).'#ah-detail' }}">Review →</a>
                        </div>
                    @empty
                        <p class="da-empty">No {{ $kind }} awaiting approval.</p>
                    @endforelse
                </div>
            @endforeach
        </section>
        <section class="da-box da-activity">
            <div class="da-title">
                <h2>Booking activity</h2>
                <select aria-label="Booking activity period" id="da-period">
                    @foreach([3,6,12] as $months)
                        <option value="{{ $months }}" @selected($months===6)>Last {{ $months }} months</option>
                    @endforeach
                </select>
            </div>
            <p class="text-sm text-slate-500">Requests created each month, all statuses</p>
            <div class="da-chart" hidden><canvas id="da-graph" role="img" aria-label="Booking requests per month"></canvas></div>
            <dl id="da-data" class="da-data">
                @foreach($activity as $entry)
                    <div data-label="{{ $entry['label'] }}"><dt>{{ $entry['period'] }}</dt><dd>{{ $entry['value'] }}</dd></div>
                @endforeach
            </dl>
        </section>
    </div>
    <section class="da-box">
        <div class="da-title"><h2>Recent bookings</h2><a class="da-link" href="{{ $url('bookings') }}">View all →</a></div>
        @include('admin.bookings')
    </section>
@elseif($section==='neighborhoods')
    @include('admin.neighborhood-manager')
@elseif($section==='reviews')
    @include('admin.review-manager')
@elseif($section==='bookings')
    @include('admin.booking-manager')
@elseif($section==='houses')
    @include('admin.houses')
@elseif($section==='owners')
    @include('admin.owners')
@elseif($section==='users')
    @include('admin.users')
@else
    @include('admin.amenity-manager')
@endif
