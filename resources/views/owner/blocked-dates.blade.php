@extends('layouts.main')
@section('content')
<style>
#dr-availability{width:min(93%,1280px);margin:auto;padding:26px 0 64px;color:#072237;overflow-wrap:anywhere}
#dr-availability *{box-sizing:border-box}
#dr-availability [hidden]{display:none!important}
#dr-availability :is(button,input,select,textarea,a):focus-visible{outline:3px solid #087D9B;outline-offset:2px}
#dr-availability svg{display:inline-block;vertical-align:middle;flex:none}
#dr-availability h1{font-weight:800;letter-spacing:-.05em;font-size:clamp(30px,3.4vw,46px);line-height:1.1}
#dr-availability h2{font-weight:800;letter-spacing:-.035em;font-size:clamp(21px,2vw,28px);line-height:1.25}
#dr-availability .av-row{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px}
#dr-availability .av-switch{display:flex;align-items:center;border:1px solid #c9d6e0;border-radius:16px;overflow:hidden;background:white;width:min(100%,385px)}
#dr-availability .av-switch img{width:34%;height:82px;object-fit:cover}
#dr-availability .av-switch select{display:block;width:100%;background-color:white;font-weight:800;border:0;font-size:17px;padding:6px 32px 4px 14px;text-overflow:ellipsis}
#dr-availability .av-switch select:focus-visible{outline-offset:-3px}
#dr-availability .av-grid{display:grid;grid-template-columns:minmax(0,1.64fr) minmax(330px,1fr);gap:20px}
#dr-availability .av-panel{min-width:0;padding:clamp(17px,2vw,28px);background:white;border:1px solid #d3e0e9;box-shadow:0 5px 18px #07223706;border-radius:21px}
#dr-availability .av-btn{display:inline-flex;align-items:center;justify-content:center;gap:9px;padding:9px 16px;min-height:44px;border-radius:13px;font-size:15px;font-weight:800;border:1px solid #a1b6c5;color:#075e76;background:#fff;cursor:pointer}
#dr-availability .av-btn:disabled{opacity:.45;cursor:not-allowed}
#dr-availability .av-btn:hover:not(:disabled){background:#e7faff}
#dr-availability .av-arrow{width:44px;color:#072237;padding:0}
#dr-availability .av-primary{min-height:53px;width:100%;font-size:17px;background:#25CDF7;color:#072237;border-color:#25CDF7}
#dr-availability .av-primary:hover:not(:disabled){background:#60defb}
#dr-availability .av-month{display:flex;align-items:center;gap:8px}
#dr-availability .av-legend{display:flex;align-items:center;flex-wrap:wrap;gap:10px 20px;font-size:13px;font-weight:600;margin:22px 0;color:#364d60}
#dr-availability .av-legend li{display:inline-flex;align-items:center;gap:7px}
#dr-availability .av-legend i{width:23px;height:20px;border-radius:6px;border:1px solid #c3d1dd}
#dr-availability .av-week{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:7px}
#dr-availability .av-day{position:relative;display:grid;place-items:center;min-width:0;min-height:clamp(57px,5vw,77px);border-radius:12px;border:1px solid #cbd9e3;font-size:18px;font-weight:800;background:#fff;color:#072237}
#dr-availability .av-day:not(:disabled):hover{border-color:#087d9b;box-shadow:inset 0 0 0 1px #087d9b}
#dr-availability [data-state="confirmed"]{background:#d1f9e0;border-color:#8cdeb1;color:#0d592f}
#dr-availability [data-state="pending"]{background:#fff0ce;border-color:#f3cc7a;color:#80500b}
#dr-availability [data-state="blocked"]{background:repeating-linear-gradient(135deg,#ffe1e6 0 5px,#fff2f3 5px 10px);border-color:#ffadb9;color:#951e33}
#dr-availability [data-state="selected"]{background:#25cdf7;border-color:#08acd5;color:#072237}
#dr-availability [data-state="past"]{background:#f5f7fa;color:#8393a2;border-color:#eef1f6}
#dr-availability .av-day[aria-current]{text-decoration:underline;text-underline-offset:4px}
#dr-availability .av-day small{position:absolute;top:3px;right:6px;font-size:12px;line-height:1}
#dr-availability .av-form{display:flex;flex-direction:column;gap:15px}
#dr-availability .av-form label{font-size:14px;font-weight:700;display:block}
#dr-availability .av-form :is(input[type=date],textarea){min-width:0;width:100%;appearance:none;display:block;background:white;color:#072237;min-height:47px;border:1px solid #b9cbd8;border-radius:12px;font-size:16px;font-weight:500;padding:10px 13px;margin-top:6px}
#dr-availability .av-summary{display:flex;align-items:center;gap:10px;padding:12px 15px;border-radius:12px;background:#ddf8fd;font-size:15px;font-weight:800}
#dr-availability .av-summary[data-invalid]{background:#fff0f1;color:#a22032}
#dr-availability .av-item{display:grid;grid-template-columns:auto minmax(0,1.8fr) minmax(0,.7fr) minmax(0,1.3fr) auto;gap:18px;align-items:center;border-top:1px solid #dde6ed;padding:18px 0;font-size:15px}
#dr-availability dialog{border:none;border-radius:20px;background:white;color:#072237;margin:auto;padding:24px;width:min(92vw,440px)}
#dr-availability dialog::backdrop{background:#07223799}
@media(max-width:900px){
 #dr-availability .av-grid{grid-template-columns:1fr}
 #dr-availability .av-switch{width:100%}
 #dr-availability .av-item{grid-template-columns:auto 1fr auto;gap:8px 12px}
 #dr-availability .av-item .av-note{grid-column:2/4}
 #dr-availability .av-item form{grid-column:2/4}
}
@media(max-width:570px){
 #dr-availability{width:94%;padding-top:14px}
 #dr-availability .av-panel{padding:14px 10px;border-radius:16px}
 #dr-availability .av-form{padding:18px 14px}
 #dr-availability .av-switch img{height:70px}
 #dr-availability .av-legend{gap:8px 12px;font-size:12px;margin:16px 0}
 #dr-availability .av-week{gap:4px}
 #dr-availability .av-day{border-radius:8px;min-height:clamp(42px,12vw,58px);font-size:15px}
 #dr-availability .av-day small{font-size:9px;top:2px;right:2px}
 #dr-availability .av-item{font-size:13px;grid-template-columns:1fr auto}
 #dr-availability .av-item .av-mark{display:none}
 #dr-availability .av-item .av-note,#dr-availability .av-item form{grid-column:1/-1}
 #dr-availability .av-month{gap:5px}
 #dr-availability .av-month button:first-child{padding:8px 10px}
}
</style>
<section id="dr-availability">
    <a class="inline-flex min-h-11 items-center gap-2 text-sm font-bold text-[#087D9B] hover:underline" href="{{ route('owner.dashboard') }}">← Owner dashboard</a>
    <header class="av-row mb-6 mt-3">
        <h1>Availability calendar</h1>
        @if($house)
            <form class="av-switch" action="{{ route('owner.blocked.index') }}" method="get">
                <img alt="" src="{{ asset($cover ?: 'houses/default.jpg') }}">
                <div class="min-w-0 flex-1">
                    <select aria-label="Choose a home" name="house">
                        @foreach($homes as $home)
                            <option value="{{ $home->id }}" @selected($home->id===$house->id)>{{ $home->title }}</option>
                        @endforeach
                    </select>
                    <p class="px-3.5 text-sm text-slate-600">{{ $area ? $area.', ' : '' }}Al Hoceima</p>
                </div>
                <input type="hidden" name="month" value="{{ $month }}">
                <button class="av-btn" data-switch type="submit">Go</button>
            </form>
        @endif
    </header>
    @if(!$house)
        <div class="av-panel text-center">
            <h2>Add your first home</h2>
            <p class="my-5">Your calendar will be available once you create a listing.</p>
            <a class="av-btn" href="{{ route('owner.houses.create') }}">Add a home</a>
        </div>
    @else
        @if(session('availability_status'))
            <p role="status" class="mb-4 rounded-xl bg-emerald-50 p-4 text-emerald-900">{{ session('availability_status') }}</p>
        @endif
        @if($errors->any())
            <p role="alert" class="mb-4 rounded-xl bg-red-50 p-4 text-red-800">{{ $errors->first() }}</p>
        @endif
        @php
            $lock = 'M5 10h14v11H5z M8 10V7a4 4 0 0 1 8 0v3';
            $initial = fn($key) => is_string(old($key)) ? old($key) : '';
        @endphp
        <div class="av-grid">
            <section class="av-panel" data-calendar data-today="{{ $today }}" data-month="{{ $month }}"
                data-ranges="{{ json_encode($ranges) }}" aria-label="Nightly availability">
                <div class="av-row">
                    <h2 data-heading aria-live="polite">{{ (new DateTimeImmutable($month.'-01'))->format('F Y') }}</h2>
                    <div class="av-month">
                        <button type="button" class="av-btn" data-today-button>Today</button>
                        <button type="button" class="av-btn av-arrow" data-prev aria-label="Previous month">
                            <svg width="22" height="22" stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="m15 5-7 7 7 7"/></svg>
                        </button>
                        <button type="button" class="av-btn av-arrow" data-next aria-label="Next month">
                            <svg width="22" height="22" stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg>
                        </button>
                    </div>
                </div>
                <ul class="av-legend">
                    @foreach(['available'=>'Available','confirmed'=>'Booked','pending'=>'Pending','blocked'=>'Blocked','selected'=>'Selected'] as $key=>$title)
                        <li><i aria-hidden="true" data-state="{{ $key }}"></i>{{ $title }}</li>
                    @endforeach
                </ul>
                <div class="av-week mb-3 text-center text-xs font-bold sm:text-sm" aria-hidden="true">
                    @foreach(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $day)<span>{{ $day }}</span>@endforeach
                </div>
                <div class="av-week" data-days></div>
                <p class="mt-4 text-sm leading-6 text-slate-600" data-instructions>Pick the first night, then the last night to block.</p>
                <noscript>Use the date fields below. The interactive calendar requires JavaScript.</noscript>
            </section>
            <form class="av-panel av-form" action="{{ route('owner.blocked.store',$house->id) }}" method="post">
                @csrf
                <h2 class="flex items-center gap-3">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true"><path d="M3 20V5h17v5M7 3v4m9-4v4M3 10h10M3 20h6M12 15h10v7H12zM14 15v-2a3 3 0 0 1 6 0v2"/></svg>
                    Block dates
                </h2>
                <label>First blocked night
                    <input type="date" name="start_date" required min="{{ $today }}" max="9999-12-30" value="{{ $initial('start_date') }}">
                </label>
                <label>Available again
                    <input type="date" name="end_date" required min="{{ $today }}" max="9999-12-31" value="{{ $initial('end_date') }}">
                </label>
                <div class="av-summary" role="status">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 15A9 9 0 0 1 9 4a9 9 0 1 0 11 11Z"/></svg>
                    <span data-summary>Select your dates</span>
                </div>
                <label>Reason <span class="font-normal text-slate-500">(optional)</span>
                    <textarea rows="3" maxlength="255" name="reason" placeholder="Maintenance, personal stay…">{{ $initial('reason') }}</textarea>
                </label>
                <button type="submit" class="av-btn av-primary mt-auto">
                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true"><path d="{{ $lock }}"/></svg>
                    <span data-submit>Block dates</span>
                </button>
            </form>
        </div>
        <section class="av-panel mt-5">
            <h2 class="mb-4">Blocked dates</h2>
            @forelse($blocks as $block)
                @php
                    $first = new DateTimeImmutable($block->start_date);
                    $end = new DateTimeImmutable($block->end_date);
                    $last = $end->modify('-1 day');
                    $nights = $first->diff($end)->days;
                    $period = $first->format('j M Y').($nights>1?' – '.$last->format('j M Y'):'');
                @endphp
                <div class="av-item">
                    <span class="av-mark grid h-10 w-10 place-items-center rounded-full bg-rose-50 text-rose-700">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true"><path d="{{ $lock }}"/></svg>
                    </span>
                    <div><strong>{{ $period }}</strong><p class="mt-1 text-xs text-slate-600">Available again {{ $end->format('j M Y') }}</p></div>
                    <span>{{ $nights }} {{ $nights===1?'night':'nights' }}</span>
                    <span class="av-note text-slate-600">{{ $block->reason ?: 'No reason provided' }}</span>
                    <form action="{{ route('owner.blocked.destroy', ['house'=>$house->id,'block'=>$block->id]) }}" method="post" data-release="{{ $period }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="av-btn">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 11h13v10H3zM10 11V7a5 5 0 0 1 10 0v2"/></svg>
                            Unblock
                        </button>
                    </form>
                </div>
            @empty
                <p class="rounded-xl bg-slate-50 p-5 text-sm text-slate-600">No current or upcoming blocks for this home.</p>
            @endforelse
        </section>
        <dialog aria-labelledby="av-confirm-title">
            <h2 id="av-confirm-title">Unblock these nights?</h2>
            <p class="my-4 font-bold" data-period></p>
            <p>Only the remaining blocked nights will reopen. Reservations will stay unchanged.</p>
            <div class="av-row mt-6">
                <button class="av-btn" type="button" data-keep autofocus>Keep blocked</button>
                <button class="av-btn" type="button" data-confirm>Unblock</button>
            </div>
        </dialog>
    @endif
</section>
@endsection
