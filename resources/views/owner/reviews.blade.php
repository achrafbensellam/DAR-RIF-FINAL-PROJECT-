@extends('layouts.main')
@section('content')
@php
    $star = 'M12 2l3 6.4 7 .9-5 4.9 1.3 7L12 18l-6.3 3.2L7 14.2 2 9.3l7-.9z';
    $tabs = ['all'=>'All reviews', 'waiting'=>'Awaiting reply', 'replied'=>'Replied'];
@endphp
<style>
    #dr-feedback{color:#072237;overflow-wrap:anywhere}
    #dr-feedback :is(button,a,select,textarea):focus-visible{outline:3px solid #087d9b;outline-offset:3px}
    #dr-feedback [hidden]{display:none!important}
    #dr-feedback .or-frame{background:white;border:1px solid #dbe4ea;border-radius:20px;padding:clamp(16px,2vw,28px);min-width:0}
    #dr-feedback .or-action{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:44px;border-radius:999px;font-weight:800;font-size:14px;color:#087d9b}
    #dr-feedback .or-action:hover{text-decoration:underline}
    #dr-feedback .or-main{padding:10px 22px;background:#25cdf7;color:#072237}
    #dr-feedback .or-main:hover{background:#67e8f9;text-decoration:none}
    #dr-feedback .or-delete{color:#ae273b}
    #dr-feedback .or-tab{display:flex;align-items:center;justify-content:center;gap:6px;min-height:46px;border-bottom:3px solid transparent;font-size:15px;font-weight:700}
    #dr-feedback .or-tab[aria-current],#dr-feedback .or-tab:hover{border-color:#087d9b;color:#087d9b}
    #dr-feedback .or-field{border:1px solid #bacbd6;border-radius:12px;background-color:white;color:#072237;font-size:16px}
    #dr-feedback .or-field:focus{border-color:#087d9b}
    #dr-feedback dialog{margin:auto;width:min(420px,92vw);padding:24px;border-radius:20px;color:#072237}
    #dr-feedback dialog::backdrop{background:#07223799}
    #dr-feedback [data-meter]{transform-origin:left}
    @media(min-width:960px){#dr-feedback .or-grid{grid-template-columns:minmax(260px,27%) minmax(0,1fr)}}
    @media(max-width:420px){#dr-feedback .or-tab{font-size:12px;gap:3px}}
</style>
<section id="dr-feedback" class="mx-auto w-[92%] max-w-7xl pb-16 pt-6">
    <header class="relative isolate overflow-hidden rounded-3xl bg-[#072237] p-6 text-white sm:p-10">
        <img src="{{ asset('darrif/coast.webp') }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover">
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#072237] via-[#072237]/60 to-transparent"></div>
        <a href="{{ route('owner.houses.index') }}" class="inline-flex min-h-11 items-center gap-2 font-semibold hover:underline">← Owner dashboard</a>
        <h1 class="mt-1 text-3xl font-extrabold tracking-tight sm:text-5xl">Guest reviews</h1>
    </header>
    @if(session('reply_notice'))
        <p role="status" class="mt-5 rounded-xl bg-emerald-50 p-4 font-semibold text-emerald-900">{{ session('reply_notice') }}</p>
    @endif
    @if($errors->any())
        <p role="alert" class="mt-5 rounded-xl bg-red-50 p-4 text-red-900">{{ $errors->first() }}</p>
    @endif
    <div id="feedback" class="or-grid mt-6 grid scroll-mt-28 items-start gap-6">
        <aside class="or-frame">
            <h2 class="text-xl font-extrabold tracking-tight">Overall rating</h2>
            <div class="mt-4 grid items-center gap-4 sm:grid-cols-2 min-[960px]:grid-cols-1">
                <div>
                    <p class="text-5xl font-extrabold tracking-tight sm:text-6xl">{{ $total ? number_format($average,1) : '—' }}</p>
                    <div class="my-3 flex gap-1" aria-hidden="true">
                        @for($i=0;$i<5;$i++)
                            <span class="relative block h-6 w-6">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="#e2e8f0"><path d="{{ $star }}"/></svg>
                                <span class="absolute inset-0 overflow-hidden" style="width:{{ max(0,min(1,($average ?? 0)-$i))*100 }}%">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="#ffb300"><path d="{{ $star }}"/></svg>
                                </span>
                            </span>
                        @endfor
                    </div>
                    <p class="text-slate-600">{{ $total }} {{ $total == 1 ? 'review' : 'reviews' }}</p>
                </div>
                <div class="space-y-2">
                    @for($i=5;$i>=1;$i--)
                        <div class="flex items-center gap-3 text-sm font-bold">
                            <span>{{ $i }}<span class="sr-only"> stars</span></span>
                            <div class="h-2.5 flex-1 overflow-hidden rounded-full bg-slate-100">
                                <div data-meter class="h-full rounded-full bg-[#087D9B]" style="width:{{ 100*($counts[$i] ?? 0)/max(1,$total) }}%"></div>
                            </div>
                            <span class="min-w-6 text-right font-medium">{{ $counts[$i] ?? 0 }}</span>
                        </div>
                    @endfor
                </div>
            </div>
            <div class="mt-5 border-t border-slate-200 pt-3">
                <a class="or-action" href="{{ route('owner.reviews.index',array_filter(['house'=>$houseId,'tab'=>'waiting'])) }}#feedback">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 6q0-3 3-3h12q3 0 3 3v9q0 3-3 3H9l-6 4Z"/></svg>
                    {{ $waiting }} awaiting reply
                </a>
            </div>
        </aside>
        <div class="min-w-0">
            <div class="mb-4 flex flex-col-reverse justify-between gap-3 border-b border-slate-200 xl:flex-row xl:items-end">
                <nav class="flex justify-between gap-1 sm:justify-start sm:gap-6" aria-label="Reply status">
                    @foreach($tabs as $key=>$text)
                        <a class="or-tab" href="{{ route('owner.reviews.index',array_filter(['house'=>$houseId,'tab'=>$key])) }}#feedback"
                            @if($tab===$key) aria-current="page" @endif>
                            {{ $text }}
                            @if($key==='waiting')
                                <span class="rounded-full bg-cyan-100 px-2 py-0.5 text-xs text-[#072237]">{{ $waiting }}</span>
                            @endif
                        </a>
                    @endforeach
                </nav>
                <form method="GET" action="{{ route('owner.reviews.index') }}#feedback" class="flex min-w-0 gap-2 xl:mb-2">
                    <input type="hidden" name="tab" value="{{ $tab }}">
                    <select data-home name="house" aria-label="Filter by home" class="or-field min-h-11 w-full min-w-0 pl-3 pr-9 xl:w-52">
                        <option value="">All homes</option>
                        @foreach($homes as $home)
                            <option value="{{ $home->id }}" @selected($houseId==$home->id)>{{ $home->title }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="or-action" data-apply>Apply</button>
                </form>
            </div>
            @forelse($reviews as $row)
                @php
                    $id = $row->id;
                    $answered = trim((string)$row->answer) !== '';
                    $restore = $errors->any() && old('reply_for') == $id;
                    $version = hash('sha256',(string)$row->answer);
                @endphp
                <article id="review-{{ $id }}" data-review class="or-frame mb-4 scroll-mt-28">
                    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="relative grid h-12 w-12 shrink-0 place-items-center overflow-hidden rounded-full bg-[#072237] font-bold text-[#65DFFF]" aria-hidden="true">
                                {{ mb_strtoupper(mb_substr($row->name,0,1)) }}
                                @if($row->photo)
                                    <img data-avatar alt="" class="absolute inset-0 h-full w-full object-cover" src="{{ asset('storage/'.ltrim($row->photo,'/')) }}">
                                @endif
                            </span>
                            <div class="min-w-0">
                                <h3 class="text-lg font-extrabold">{{ $row->name }}</h3>
                                <p class="text-sm text-slate-600">{{ $row->created_at ? (new DateTimeImmutable($row->created_at))->format('j M Y') : '' }}</p>
                            </div>
                        </div>
                        <a href="{{ route('owner.houses.show',$row->home_id) }}" class="flex min-w-0 items-center gap-3 text-sm font-bold hover:underline sm:max-w-[46%]">
                            <img class="h-10 w-16 shrink-0 rounded-lg object-cover sm:h-14 sm:w-24" alt="" loading="lazy"
                                src="{{ asset($row->cover ?: 'houses/default.jpg') }}" data-cover="{{ asset('houses/default.jpg') }}">
                            {{ $row->title }}
                        </a>
                    </div>
                    <div class="mb-2 mt-4 flex gap-0.5" role="img" aria-label="{{ $row->rating }} out of 5 stars">
                        @for($i=1;$i<=5;$i++)
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="{{ $i <= $row->rating ? '#ffb300' : '#cbd5e1' }}" aria-hidden="true"><path d="{{ $star }}"/></svg>
                        @endfor
                    </div>
                    <p dir="auto" class="whitespace-pre-line leading-relaxed">{{ $row->comment }}</p>
                    @if($answered)
                        <div class="mt-4 rounded-xl bg-slate-50 p-4">
                            <strong class="text-sm text-[#087D9B]">Your reply</strong>
                            <p dir="auto" class="mt-1 whitespace-pre-line">{{ $row->answer }}</p>
                        </div>
                    @endif
                    <div data-actions class="mt-2 flex flex-wrap justify-end gap-5">
                        @if($answered)
                            <button type="button" class="or-action or-delete" data-remove hidden>Delete reply</button>
                        @endif
                        <button type="button" data-edit hidden class="or-action" aria-controls="editor-{{ $id }}" aria-expanded="false">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m10 5-7 7 7 7M3 12h11q7 0 7 7"/></svg>
                            {{ $answered ? 'Edit reply' : 'Reply' }}
                        </button>
                    </div>
                    <form data-editor id="editor-{{ $id }}" @if($restore) data-restore @endif
                        action="{{ route('owner.reviews.update',$id) }}" method="POST" class="mt-3 border-t border-slate-200 pt-4">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="version" value="{{ $version }}">
                        <label class="text-sm font-bold" for="reply-{{ $id }}">Your public reply</label>
                        <textarea id="reply-{{ $id }}" name="reply" rows="3" required maxlength="2000" dir="auto"
                            class="or-field mt-2 block w-full resize-y p-3" placeholder="Write a reply to your guest…">{{ $restore && is_string(old('reply')) ? old('reply') : $row->answer }}</textarea>
                        @if($restore)
                            <p class="mt-2 text-sm text-red-800" role="alert">{{ $errors->first() }}</p>
                        @endif
                        <div class="mt-4 flex flex-wrap items-center justify-end gap-4">
                            <button data-cancel type="button" hidden class="or-action">Cancel</button>
                            <button type="submit" class="or-action or-main">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true"><path d="m2 10 20-8-8 20-3-9-9-3Zm9 3L22 2"/></svg>
                                {{ $answered ? 'Save changes' : 'Publish reply' }}
                            </button>
                        </div>
                    </form>
                    @if($answered)
                        <dialog aria-labelledby="remove-{{ $id }}">
                            <h3 id="remove-{{ $id }}" class="text-xl font-extrabold">Delete your reply?</h3>
                            <p class="my-4 text-slate-600">The review by {{ $row->name }} and its rating will stay public.</p>
                            <form class="flex flex-wrap justify-end gap-5" action="{{ route('owner.reviews.destroy',$id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="version" value="{{ $version }}">
                                <button type="button" data-keep class="or-action" autofocus>Keep reply</button>
                                <button type="submit" name="confirm_delete" value="1" class="or-action or-delete">Delete reply</button>
                            </form>
                        </dialog>
                    @endif
                </article>
            @empty
                <div class="or-frame text-center">
                    <h3 class="my-3 text-xl font-extrabold">{{ !$total ? 'No reviews yet' : ($tab==='waiting' ? 'All caught up' : 'No replies yet') }}</h3>
                    <p class="mb-4 text-slate-600">{{ !$total ? 'Guest reviews will appear here after a completed stay.' : ($tab==='waiting' ? 'You’ve replied to every review in this selection.' : 'Your published replies will appear here.') }}</p>
                    <a class="or-action" href="{{ route('owner.reviews.index') }}#feedback">Show all homes and reviews →</a>
                </div>
            @endforelse
            @if($reviews->hasPages())
                {{ $reviews->links() }}
            @endif
        </div>
    </div>
</section>
@endsection
