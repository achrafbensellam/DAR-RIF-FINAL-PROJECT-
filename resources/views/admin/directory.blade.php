<div class="da-title">
    <h1>{{ $sections[$section] }}</h1>
    <a class="da-link" href="{{ $url('overview') }}">← Overview</a>
</div>
<section class="da-box">
    <div class="da-title">
        <h2>{{ number_format($rows->total()) }} {{ $rows->total()===1?'record':'records' }}</h2>
        @if($section==='houses')
            <nav class="flex flex-wrap gap-4" aria-label="House status">
                @foreach(['all'=>'All','live'=>'Published','pending'=>'In review'] as $key=>$label)
                    <a class="da-link" href="{{ $url('houses',$key==='all'?null:$key) }}" @if(($filter ?? 'all')===$key) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
        @endif
    </div>
    @if($section==='bookings')
        @include('admin.bookings',['bookings'=>$rows])
    @else
        @forelse($rows as $row)
            <div class="da-person da-record" id="item-{{ $row->id }}">
                @if($section==='owners' || $section==='users')
                    <span class="da-face">{{ $initial($row->name) }}@if($row->photo)<img alt="" src="{{ $avatar($row->photo) }}">@endif</span>
                    <div class="min-w-0 flex-1">
                        <b>{{ $row->name }}</b>
                        <p class="text-sm text-slate-600">{{ $row->email }}</p>
                        @if($section==='owners')
                            <p class="text-sm">{{ $row->country }} · {{ $row->created_at ? substr($row->created_at,0,10) : 'Date unavailable' }}</p>
                        @else
                            <p class="text-sm capitalize">{{ $row->role }}</p>
                        @endif
                    </div>
                    @if($section==='owners')
                        <span class="da-status">{{ $row->submitted?'ID submitted':'Awaiting ID' }}</span>
                    @else
                        <span class="da-status">{{ $row->is_blocked?'Blocked':($row->role==='owner' && !$row->is_approved?'In review':'Active') }}</span>
                    @endif
                @elseif($section==='houses')
                    <img src="{{ $cover($row->cover) }}" class="da-thumb" alt="" data-fallback="{{ $cover(null) }}">
                    <div class="min-w-0 flex-1">
                        <a href="{{ route('owner.houses.show',$row->id) }}" class="da-link">{{ $row->title }} ↗</a>
                        <p class="text-sm text-slate-600">{{ $row->name }} · {{ $cash($row->price_per_night) }} / night</p>
                    </div>
                    <span class="da-status">{{ !$row->is_published?'Draft':($row->is_approved?'Published':'In review') }}</span>
                @elseif($section==='reviews')
                    <div><b>{{ $row->name }} · {{ $row->title ?? 'Unlinked review' }}</b>
                        <span class="da-status">{{ $row->rating }}/5</span>
                        <p dir="auto" class="mt-2 whitespace-pre-line">{{ $row->comment }}</p>
                    </div>
                @else
                    <b class="flex-1">{{ $row->name }}</b>
                    <span>{{ $row->homes }} {{ $row->homes==1?'home':'homes' }}</span>
                @endif
            </div>
        @empty
            <p class="da-empty">No matching records.</p>
        @endforelse
    @endif
    @if($rows->hasPages())
        <nav class="da-title mt-5" aria-label="Pagination">
            @if($rows->previousPageUrl())<a class="da-link" href="{{ $rows->previousPageUrl() }}">← Previous</a>@endif
            <span>Page {{ $rows->currentPage() }} of {{ $rows->lastPage() }}</span>
            @if($rows->nextPageUrl())<a class="da-link" href="{{ $rows->nextPageUrl() }}">Next →</a>@endif
        </nav>
    @endif
</section>
