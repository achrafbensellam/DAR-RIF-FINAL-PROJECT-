@extends('layouts.main')
@section('content')
@php
    $tabs = ['all'=>'All trips','upcoming'=>'Upcoming','pending'=>'Pending','past'=>'Past','cancelled'=>'Cancelled'];
    $labels = ['confirmed'=>'Confirmed','pending'=>'Pending','completed'=>'Completed','refused'=>'Declined','cancelled'=>'Cancelled'];
    $cash = fn($v)=>rtrim(rtrim(number_format($v,2,'.',','),'0'),'.').' MAD';
    $date = fn($v)=>(new DateTimeImmutable(substr($v,0,10)))->format('j M Y');
    $calendar = 'M3 5h18v16H3zM3 10h18M7 3v4m10-4v4';
    $people = 'M2 21v-2q0-5 7-5t7 5v2M9 10a4 4 0 1 0 0-8 4 4 0 1 0 0 8M17 3a4 4 0 0 1 0 7M18 14q4 1 4 6';
    $featured = $trips->currentPage() === 1 && $trips->first()?->status === 'confirmed';
@endphp
<style>
#dr-trips{width:min(92%,1240px);margin:0 auto;padding:40px 0 70px;color:#072237;overflow-wrap:anywhere}
#dr-trips *{box-sizing:border-box}
#dr-trips [hidden],#dr-trips input[type=hidden]{display:none!important}
#dr-trips :is(a,button,input,textarea):focus-visible{outline:3px solid #087d9b;outline-offset:3px}
#dr-trips svg{flex:none;display:inline-block;vertical-align:middle}
#dr-trips .dt-line{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
#dr-trips h1{font-size:clamp(32px,4vw,48px);font-weight:800;line-height:1.15;letter-spacing:-.05em}
#dr-trips .dt-btn{min-height:46px;padding:10px 20px;border-radius:15px;display:inline-flex;gap:9px;align-items:center;justify-content:center;font-size:15px;font-weight:800;border:1px solid #072237;background:white;color:#072237;cursor:pointer;text-decoration:none}
#dr-trips .dt-btn:hover{background:#effaff}
#dr-trips .dt-primary{background:#25cdf7;border-color:#25cdf7}
#dr-trips .dt-primary:hover{background:#61dcfa}
#dr-trips .dt-tabs{display:flex;flex-wrap:wrap;gap:0 20px;border-bottom:1px solid #cedbe5;margin:18px 0 26px}
#dr-trips .dt-tabs a{padding:15px 10px;min-height:44px;font-weight:700;color:#35495a;border-bottom:4px solid transparent}
#dr-trips .dt-tabs a[aria-current],#dr-trips .dt-tabs a:hover{border-color:#25cdf7;color:#087d9b}
#dr-trips .dt-grid{display:grid;gap:22px;grid-template-columns:repeat(2,minmax(0,1fr))}
#dr-trips .dt-card{display:grid;grid-template-columns:42% minmax(0,1fr);background:#fff;border-radius:21px;overflow:hidden;border:1px solid #d8e3eb;box-shadow:0 4px 18px #07223706;min-width:0}
#dr-trips .dt-main{grid-column:1/-1;grid-template-columns:45% minmax(0,1fr)}
#dr-trips .dt-cover{position:relative;min-height:222px;background:#e3f4f8}
#dr-trips .dt-cover img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
#dr-trips .dt-next{position:absolute;top:18px;left:18px;background:white;padding:9px 14px;border-radius:12px;display:flex;align-items:center;gap:8px;font-size:14px;font-weight:800}
#dr-trips .dt-content{padding:21px;min-width:0;display:flex;flex-direction:column;gap:10px;align-items:flex-start}
#dr-trips .dt-main .dt-content{display:block;padding:clamp(22px,2.2vw,34px)}
#dr-trips .dt-card h3,#dr-trips dialog h2{font-size:clamp(20px,1.65vw,25px);font-weight:800;letter-spacing:-.035em;line-height:1.24}
#dr-trips .dt-main h3{font-size:clamp(26px,2.55vw,34px)}
#dr-trips .dt-status{display:inline-flex;align-items:center;gap:7px;background:#eef2f6;color:#425268;border-radius:99px;padding:6px 12px;font-size:13px;font-weight:800}
#dr-trips .dt-confirmed{background:#e2f8ed;color:#08753c}
#dr-trips .dt-pending{background:#fff1d9;color:#995000}
#dr-trips .dt-completed{background:#daf6fe;color:#086b88}
#dr-trips .dt-refused{background:#fff0f1;color:#a12436}
#dr-trips .dt-info{display:flex;align-items:center;gap:9px;font-size:14px;line-height:1.5}
#dr-trips .dt-dates{display:grid;grid-template-columns:1fr 1fr .85fr;border-top:1px solid #dce5ec;border-bottom:1px solid #dce5ec;margin:22px 0;padding:18px 0}
#dr-trips .dt-dates div{padding:0 14px;display:flex;align-items:center;gap:9px}
#dr-trips .dt-dates div+div{border-left:1px solid #dce5ec}
#dr-trips .dt-dates div:first-child{padding-left:0}
#dr-trips .dt-dates div:last-child{padding-right:0}
#dr-trips .dt-dates small{display:block;font-size:13px;color:#526477;margin-bottom:4px}
#dr-trips .dt-dates strong{font-size:15px;font-weight:800}
#dr-trips .dt-actions{display:flex;flex-wrap:wrap;gap:12px;align-items:center;margin-top:22px}
#dr-trips .dt-actions .dt-primary{flex:1}
#dr-trips .dt-link{display:inline-flex;align-items:center;gap:6px;color:#087d9b;min-height:44px;font-weight:800;font-size:14px}
#dr-trips .dt-link:hover{text-decoration:underline}
#dr-trips .dt-red{color:#b42335}
#dr-trips .dt-danger{background:#b42335;border-color:#b42335;color:white}
#dr-trips .dt-danger:hover{background:#971a2b}
#dr-trips dialog{margin:auto;width:min(92vw,530px);max-height:88vh;max-height:88dvh;overflow-y:auto;border:0;padding:24px;border-radius:22px;box-shadow:0 20px 70px #07223740;color:#072237;background:white}
#dr-trips dialog::backdrop{background:#041b2ab0}
#dr-trips .dt-close{width:44px;height:44px;display:grid;place-items:center;border-radius:50%;background:#f1f5f9;font-size:23px}
#dr-trips .dt-summary{display:grid;gap:12px;padding:18px 0;border-block:1px solid #dce5ec;margin:18px 0;font-size:14px}
#dr-trips .dt-summary dd{font-weight:700}
#dr-trips button:disabled{opacity:.6;cursor:wait}
@media(max-width:1130px){
 #dr-trips .dt-dates svg{display:none}
 #dr-trips .dt-grid{gap:16px}
 #dr-trips .dt-content{padding:16px}
 #dr-trips .dt-card{grid-template-columns:37% minmax(0,1fr)}
 #dr-trips .dt-main{grid-template-columns:41% minmax(0,1fr)}
}
@media(max-width:940px){
 #dr-trips .dt-grid{grid-template-columns:minmax(0,1fr)}
 #dr-trips .dt-card{grid-template-columns:40% minmax(0,1fr)}
 #dr-trips .dt-main{grid-template-columns:35% minmax(0,1fr)}
 #dr-trips .dt-dates div{padding:0 9px}
 #dr-trips .dt-tabs{gap:0 10px}
}
@media(max-width:720px){
 #dr-trips{padding-top:24px}
 #dr-trips .dt-main{grid-template-columns:1fr}
 #dr-trips .dt-main .dt-cover{min-height:0;aspect-ratio:16/10}
 #dr-trips .dt-main .dt-content{padding:18px}
 #dr-trips .dt-tabs{gap:0 14px;margin:12px 0 18px}
 #dr-trips .dt-tabs a{font-size:14px;padding:12px 0}
 #dr-trips .dt-dates strong{font-size:13px}
 #dr-trips .dt-dates{margin:16px 0;padding:14px 0}
 #dr-trips .dt-btn{padding:10px 13px;font-size:14px}
 #dr-trips .dt-actions{gap:8px;margin-top:16px}
 #dr-trips dialog{padding:18px}
}
@media(max-width:510px){
 #dr-trips .dt-card{grid-template-columns:1fr}
 #dr-trips .dt-cover{min-height:0;aspect-ratio:16/9}
 #dr-trips .dt-main .dt-content{padding:14px}
 #dr-trips .dt-actions .dt-red{width:100%;justify-content:center}
 #dr-trips .dt-tabs{gap:0 12px}
 #dr-trips .dt-dates div{padding:0 6px}
 #dr-trips .dt-dates{grid-template-columns:1fr 1fr .7fr}
}
#dr-trips dialog.dr-review{padding:0;width:min(94vw,580px);max-width:96vw;max-height:94dvh;overscroll-behavior:contain;scroll-padding:16px}
#dr-trips .dr-review header{min-height:clamp(138px,26vh,222px)}
#dr-trips .dr-review h2{font-size:clamp(23px,5vw,32px)}
#dr-trips [data-stars] label svg{color:#cbd5e1}
#dr-trips [data-stars] label.lit svg{color:#ffb300}
#dr-trips [data-stars] input:focus-visible+svg{outline:3px solid #087d9b;outline-offset:2px;border-radius:6px}
body:has(#dr-trips .dr-review[open]){overflow:hidden}
@media(max-height:700px){
 #dr-trips .dr-review header{min-height:108px;padding:12px 18px}
 #dr-trips .dr-review form{padding-block:14px}
 #dr-trips .dr-review textarea{height:82px}
}
</style>
<section id="dr-trips">
    <header class="dt-line">
        <h1>My trips</h1>
        <a class="dt-btn" href="{{ route('houses.index') }}">Explore homes <span aria-hidden="true">↗</span></a>
    </header>
    <nav class="dt-tabs" aria-label="Filter trips">
        @foreach($tabs as $key=>$title)
            <a href="{{ route('trips.index',['tab'=>$key]) }}" @if($tab===$key) aria-current="page" @endif>{{ $title }}</a>
        @endforeach
    </nav>
    @if(session('trip_notice'))
        <p class="mb-6 rounded-xl bg-emerald-50 p-4 text-emerald-900" role="status">{{ session('trip_notice') }}</p>
    @endif
    @if($errors->any())
        <p class="mb-6 rounded-xl bg-red-50 p-4 text-red-800" role="alert">{{ $errors->first() }}</p>
    @endif
    <div class="dt-grid">
    @forelse($trips as $trip)
        @php
            $main = $featured && $loop->first;
            $id = $trip->id;
            $guestText = $trip->guests.($trip->guests==1?' guest':' guests');
            $address = $trip->status==='confirmed' ? $trip->exact_address : null;
            $location = implode(', ',array_filter([$address,$trip->area,'Al Hoceima']));
            $maps = $address ? 'https://www.google.com/maps/dir/?api=1&destination='.rawurlencode($location.', Morocco') : null;
            $badge = $labels[$trip->status] ?? 'Unavailable';
            $symbol = match($trip->status){'confirmed','completed'=>'✓','pending'=>'◷',default=>'×'};
            $deposit = $trip->deposit_paid_at?'Deposit paid':'Deposit unpaid';
            $policyText = match($trip->policy) {
                'forfeit'=>'Less than 14 days remain. Your deposit of '.$cash($trip->deposit).' will not be refunded.',
                'refundable'=>'At least 14 days remain. Your deposit of '.$cash($trip->deposit).' is refundable. Repayment is arranged with the host.',
                default=>'No deposit payment has been recorded for this trip.',
            };
        @endphp
        @if($featured && $loop->iteration===2)
            <h2 class="col-span-full mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $tab==='upcoming'?'More stays':'Other trips' }}</h2>
        @endif
        <article class="dt-card {{ $main?'dt-main':'' }}">
            <div class="dt-cover">
                <img src="{{ asset($trip->cover ?: 'houses/default.jpg') }}" alt="{{ $trip->title }}" loading="{{ $main?'eager':'lazy' }}" data-default="{{ asset('houses/default.jpg') }}">
                @if($main)
                    <span class="dt-next">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#087D9B" stroke-width="2" aria-hidden="true"><path d="{{ $calendar }}"/></svg>
                        {{ $trip->days>0?'Next trip · '.$trip->days.($trip->days===1?' day':' days'):'Current stay' }}
                    </span>
                @endif
            </div>
            <div class="dt-content">
                @if($main)
                    <div class="dt-line">
                        <h3>{{ $trip->title }}</h3>
                        <span class="dt-status dt-confirmed">✓ Confirmed</span>
                    </div>
                    <p class="dt-info mt-3">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#087D9B" stroke-width="2" aria-hidden="true"><path d="M12 22s8-8 8-13a8 8 0 1 0-16 0c0 5 8 13 8 13Z"/><circle cx="12" cy="9" r="3"/></svg>
                        {{ $location }}
                    </p>
                    <div class="dt-dates">
                        @foreach([['Check-in',$date($trip->start_date),$calendar],['Check-out',$date($trip->end_date),$calendar],['Guests',$guestText,$people]] as [$label,$value,$icon])
                            <div>
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#087D9B" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.85" aria-hidden="true"><path d="{{ $icon }}"/></svg>
                                <span><small>{{ $label }}</small><strong>{{ $value }}</strong></span>
                            </div>
                        @endforeach
                    </div>
                    <div class="dt-line">
                        <strong class="text-xl font-extrabold">{{ $cash($trip->total) }} total</strong>
                        <span class="text-sm font-bold {{ $trip->deposit_paid_at?'text-emerald-700':'text-amber-800' }}">{{ $trip->deposit_paid_at?'✓ ':'' }}{{ $deposit }} · {{ $cash($trip->deposit) }}</span>
                    </div>
                    <div class="dt-actions">
                        <button type="button" class="dt-btn dt-primary" data-open-trip="view-{{ $id }}">View trip →</button>
                        @if($maps)
                            <a class="dt-btn" target="_blank" rel="noopener noreferrer" href="{{ $maps }}">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true"><path d="M21 3 3 10l8 3 3 8Z"/></svg>
                                Directions
                            </a>
                        @endif
                        @if($trip->canCancel)
                            <button type="button" class="dt-link dt-red" data-open-trip="cancel-{{ $id }}">{{ $trip->policy==='forfeit'?'Cancel · lose deposit':'Cancel trip' }}</button>
                        @endif
                    </div>
                @else
                    <span class="dt-status dt-{{ $trip->status }}">{{ $symbol }} {{ $badge }}</span>
                    <h3>{{ $trip->title }}</h3>
                    <p class="dt-info">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#087D9B" stroke-width="1.8" aria-hidden="true"><path d="{{ $calendar }}"/></svg>
                        {{ $date($trip->start_date) }} – {{ $date($trip->end_date) }}
                    </p>
                    <p class="dt-info">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#087D9B" stroke-width="1.8" aria-hidden="true"><path d="{{ $people }}"/></svg>
                        {{ $guestText }} · {{ $cash($trip->total) }}
                    </p>
                    <div class="mt-auto flex flex-wrap gap-x-4">
                        <button type="button" class="dt-link" data-open-trip="view-{{ $id }}">{{ $trip->status==='pending'?'View request':'View trip' }} →</button>
                        @if($trip->canReview)
                            <button type="button" class="dt-link" data-open-trip="review-{{ $id }}">☆ Leave a review</button>
                        @endif
                    </div>
                @endif
            </div>
        </article>
        <dialog id="view-{{ $id }}" aria-labelledby="title-{{ $id }}">
            <div class="dt-line">
                <span class="dt-status dt-{{ $trip->status }}">{{ $symbol }} {{ $badge }}</span>
                <button type="button" data-close-trip class="dt-close" aria-label="Close details">×</button>
            </div>
            <h2 id="title-{{ $id }}" class="mt-3">{{ $trip->title }}</h2>
            <p class="mt-2 text-slate-600">{{ $location }}</p>
            @if($maps)
                <a class="dt-link" target="_blank" rel="noopener noreferrer" href="{{ $maps }}">Directions in Google Maps ↗</a>
            @elseif($trip->status==='pending')
                <p class="mt-2 text-sm">The address will appear when the host confirms your stay.</p>
            @endif
            <dl class="dt-summary">
                @foreach(['Check-in'=>$date($trip->start_date),'Check-out'=>$date($trip->end_date),'Guests'=>$trip->guests,'Nights'=>$trip->nights,'Accommodation'=>$cash($trip->subtotal),'Cleaning fee'=>$cash($trip->cleaning_fee),'Discount'=>'− '.$cash($trip->discount),'Total'=>$cash($trip->total)] as $term=>$val)
                    <div class="dt-line"><dt>{{ $term }}</dt><dd>{{ $val }}</dd></div>
                @endforeach
                <div class="dt-line"><dt>{{ $trip->deposit_paid_at?'Deposit recorded':'Deposit amount' }}</dt><dd>{{ $cash($trip->deposit) }}</dd></div>
                @if($trip->deposit_paid_at)
                    <div class="dt-line"><dt>Recorded on</dt><dd>{{ $date($trip->deposit_paid_at) }}</dd></div>
                @elseif(in_array($trip->status,['pending','confirmed']))
                    <p class="text-amber-800">No deposit payment recorded.</p>
                @endif
            </dl>
            @include('components.booking-cancellation', [
    'reservation' => $trip
])
            @if(filled($trip->message))
                <p class="mb-3 text-sm"><strong>Your message</strong><br>{{ $trip->message }}</p>
            @endif
            @if($trip->review)
                <div class="rounded-xl bg-slate-50 p-4 text-sm">
                    <strong>Your rating · {{ $trip->review->rating }}/5</strong>
                    <p class="mt-2">{{ $trip->review->comment }}</p>
                    @if(filled($trip->review->reply ?? $trip->review->replay ?? null))
                        <p class="mt-3 border-t pt-3"><strong>Host reply</strong><br>{{ $trip->review->reply ?? $trip->review->replay }}</p>
                    @endif
                </div>
            @endif
            @if($trip->canCancel)
                <button type="button" class="dt-link dt-red" data-open-trip="cancel-{{ $id }}">{{ $trip->policy==='forfeit'?'Cancel trip · deposit not refunded':'Cancel trip' }}</button>
            @endif
            @if($trip->canReview)
                <button type="button" class="dt-btn dt-primary" data-open-trip="review-{{ $id }}">☆ Leave a review</button>
            @endif
        </dialog>
        @if($trip->canCancel)
            <dialog id="cancel-{{ $id }}" aria-labelledby="cancel-title-{{ $id }}">
                <h2 id="cancel-title-{{ $id }}">Cancel booking for {{ $trip->title }}?</h2>
                <p class="mt-3 font-bold">{{ $trip->title }} · {{ $date($trip->start_date) }}</p>
                <p class="my-5 rounded-xl bg-amber-50 p-4 text-sm leading-6 text-amber-950">{{ $policyText }}</p>
                <form action="{{ route('trips.cancel',$id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="policy" value="{{ $trip->policy }}">
                    <input type="hidden" name="state" value="{{ $trip->status }}">
                    <label class="flex items-start gap-3 text-sm">
                        <input type="checkbox" required name="confirm_cancel" value="1" class="mt-0.5 rounded">
                        I understand the cancellation terms and want to release these dates.
                    </label>
                    <div class="dt-actions">
                        <button type="button" class="dt-btn" data-close-trip autofocus>Keep trip</button>
                        <button type="submit" class="dt-btn dt-danger">{{ $trip->policy==='forfeit'?'Cancel & lose '.$cash($trip->deposit):'Confirm cancellation' }}</button>
                    </div>
                </form>
            </dialog>
        @endif
        @if($trip->canReview)
            @php
                $restore = old('review_for') == $id;
                $ratingText = [1=>'Poor', 2=>'Fair', 3=>'Good', 4=>'Very good', 5=>'Excellent'];
            @endphp
            <dialog id="review-{{ $id }}" class="dr-review" aria-labelledby="review-title-{{ $id }} review-home-{{ $id }}"
                    @if($errors->any() && $restore) data-reopen @endif>
                <header class="relative isolate flex items-end overflow-hidden bg-[#072237] p-5 text-white sm:p-7">
                    <img class="absolute inset-0 -z-20 h-full w-full object-cover" loading="lazy" alt=""
                         src="{{ asset($trip->cover ?: 'houses/default.jpg') }}" data-default="{{ asset('houses/default.jpg') }}">
                    <div class="absolute inset-0 -z-10 bg-gradient-to-t from-[#041827] via-[#072237]/25 to-transparent"></div>
                    <button type="button" data-close-trip aria-label="Close review"
                            class="absolute right-3 top-3 grid h-11 w-11 place-items-center rounded-full bg-white text-[#072237] shadow hover:bg-cyan-50">
                        <svg width="21" height="21" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 5l14 14M19 5 5 19"/></svg>
                    </button>
                    <div class="min-w-0 pt-9">
                        <p id="review-home-{{ $id }}" class="truncate text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $trip->title }}</p>
                        <p class="mt-1 flex items-center gap-2 text-sm font-semibold">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="{{ $calendar }}"/></svg>
                            {{ $date($trip->start_date) }} – {{ $date($trip->end_date) }}
                        </p>
                    </div>
                </header>
                <form action="{{ route('trips.review', $id) }}" method="POST" class="p-4 sm:px-7 sm:py-6">
                    @csrf
                    <input type="hidden" name="review_for" value="{{ $id }}">
                    <h2 id="review-title-{{ $id }}" class="text-center">How was your stay?</h2>
                    <fieldset class="mt-2 min-w-0">
                        <legend class="sr-only">Rate your stay from one to five stars</legend>
                        <div class="flex justify-center" data-stars>
                            @foreach($ratingText as $score => $word)
                                <label class="relative grid h-12 w-12 cursor-pointer place-items-center sm:w-14">
                                    <input type="radio" name="rating" value="{{ $score }}" required
                                           class="sr-only" data-word="{{ $word }}" aria-label="{{ $score }} out of 5, {{ $word }}"
                                           @checked($restore && old('rating') == $score)>
                                    <svg width="36" height="36" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m12 2 3 6.4 7 .9-5 4.9 1.3 7-6.3-3.4-6.3 3.4 1.3-7-5-4.9 7-.9Z"/>
                                    </svg>
                                </label>
                            @endforeach
                        </div>
                        <p data-rating-text class="text-center text-base font-extrabold text-[#087D9B]" aria-live="polite">Select a rating</p>
                    </fieldset>
                    <label class="mt-3 block font-bold" for="comment-{{ $id }}">Your review</label>
                    <textarea id="comment-{{ $id }}" class="mt-2 block w-full resize-y rounded-xl border border-slate-300 bg-white p-3 text-base leading-relaxed"
                              required name="comment" rows="3" maxlength="2000" aria-describedby="public-{{ $id }}"
                              placeholder="What stood out about your stay?">{{ $restore && is_string(old('comment')) ? old('comment') : '' }}</textarea>
                    <p class="mt-2 flex items-center gap-2 text-sm text-slate-600" id="public-{{ $id }}">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/><ellipse cx="12" cy="12" rx="4" ry="10"/><path d="M2 12h20"/>
                        </svg>
                        Your rating and comment will be public.
                    </p>
                    @if($errors->any() && $restore)
                        <p class="mt-3 rounded-xl bg-red-50 p-3 text-sm text-red-800" role="alert">{{ $errors->first() }}</p>
                    @endif
                    <div class="mt-5 flex flex-wrap items-center justify-between gap-2">
                        <button type="button" data-close-trip class="min-h-12 rounded-full px-2 font-semibold hover:underline">Cancel</button>
                        <button type="submit" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full bg-[#25CDF7] px-4 text-sm font-extrabold text-[#072237] hover:bg-cyan-300 sm:px-7 sm:text-base">
                            Publish review
                            <svg width="20" height="20" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none" aria-hidden="true"><path d="M3 12h17m-7-7 7 7-7 7"/></svg>
                        </button>
                    </div>
                </form>
            </dialog>
        @endif
    @empty
        <div class="col-span-full rounded-3xl border border-slate-200 bg-white px-5 py-14 text-center">
            <h2 class="text-2xl font-extrabold">{{ $tab==='all'?'Your first stay awaits':'No trips in this tab' }}</h2>
            <p class="my-4 text-slate-600">Explore homes on the coast of Al Hoceima.</p>
            <a class="dt-btn dt-primary" href="{{ route('houses.index') }}">Explore homes →</a>
        </div>
    @endforelse
    </div>
    @if($trips->hasPages())<div class="mt-7">{{ $trips->links() }}</div>@endif
    <noscript>Enable JavaScript to see trip details, cancel or review a stay.</noscript>
</section>
@endsection
