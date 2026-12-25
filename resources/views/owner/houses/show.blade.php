@extends('layouts.main')
@section('content')
@php
    $gallery = $house->photos->sortBy('position')->filter(fn($photo) => filled($photo->path))->values();
    $count = $gallery->count();
    $live = $house->is_published && $house->is_approved;
    $money = fn($amount) => number_format((float)$amount, 2, '.', ',');
    $stats = [
        ['Guests', $house->max_guests, 'M16 21v-2a5 5 0 0 0-5-5H7a5 5 0 0 0-5 5v2 M9 10a4 4 0 1 0 0-8 4 4 0 1 0 0 8 M17 3a4 4 0 0 1 0 7 M18 14q4 1 4 6'],
        ['Rooms', $house->rooms, 'M3 21h18 M6 21V3h12v18 M14 12h.5'],
        ['Beds', $house->beds, 'M2 5v15 M22 20v-8a3 3 0 0 0-3-3h-7v7 M2 16h20 M7 9a2 2 0 1 0 0 4 2 2 0 1 0 0-4'],
        ['Bathrooms', $house->bathrooms, 'M2 12h20 M3 12v2a5 5 0 0 0 5 5h8a5 5 0 0 0 5-5v-2 M5 12V5a3 3 0 0 1 6 0 M9 6h4 M7 19l-1 2 M17 19l1 2'],
    ];
@endphp
<style>
#dr-home{width:min(92%,1160px);margin:0 auto;padding:30px 0 60px;color:#072237;overflow-wrap:anywhere}
#dr-home *{box-sizing:border-box}
#dr-home svg{flex:none;display:inline-block;vertical-align:middle}
#dr-home .dr-top{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;margin:18px 0 22px}
#dr-home h1{font-size:clamp(26px,3vw,38px);line-height:1.18;letter-spacing:-.045em;font-weight:800}
#dr-home h2{font-size:21px;line-height:1.3;letter-spacing:-.03em;font-weight:800}
#dr-home .dr-edit{display:inline-flex;align-items:center;justify-content:center;gap:9px;min-height:46px;padding:0 23px;background:#25cdf7;color:#072237;border-radius:99px;font-size:14px;font-weight:800}
#dr-home .dr-edit:hover{background:#65dfff}
#dr-home .dr-grid{display:grid;grid-template-columns:1.95fr 1fr;grid-template-rows:repeat(2,minmax(0,1fr));gap:10px;height:clamp(310px,35vw,440px);border-radius:22px;overflow:hidden}
#dr-home .dr-grid[data-n="1"]{grid-template-columns:1fr}
#dr-home .dr-grid[data-n="2"]{grid-template-columns:1fr 1fr}
#dr-home .dr-grid a{min-width:0;min-height:0;overflow:hidden;position:relative;background:#e2e8f0;cursor:zoom-in}
#dr-home .dr-grid a:first-child,#dr-home .dr-grid[data-n="2"] a{grid-row:span 2}
#dr-home .dr-grid img{display:block;width:100%;height:100%;object-fit:cover}
#dr-home .dr-grid a:focus-visible{outline:4px solid #25cdf7;outline-offset:-5px}
#dr-home .dr-count{position:absolute;bottom:14px;right:14px;background:white;color:#072237;padding:9px 14px;border-radius:12px;font-size:13px;font-weight:800;display:flex;align-items:center;gap:8px}
#dr-home .dr-body{display:grid;grid-template-columns:minmax(0,1fr) minmax(310px,34%);gap:clamp(28px,4vw,60px);align-items:start;margin-top:30px}
#dr-home .dr-stats{display:grid;grid-template-columns:repeat(4,1fr);border:1px solid #dce6ed;border-radius:18px;background:white;padding:20px 0}
#dr-home .dr-stat{text-align:center;display:grid;justify-items:center;gap:4px;font-size:13px;color:#475569}
#dr-home .dr-stat+.dr-stat{border-left:1px solid #dce6ed}
#dr-home .dr-stat strong{font-size:20px;color:#072237;font-weight:800}
#dr-home .dr-rates{background:#072237;color:white;border-radius:22px;padding:clamp(21px,2.5vw,30px);box-shadow:0 12px 30px #07223712}
#dr-home .dr-row{display:flex;flex-wrap:wrap;justify-content:space-between;gap:6px 12px;margin-top:16px;font-size:14px}
#dr-home .dr-row dt{color:#c4d5df}
#dr-home .dr-row dd{font-weight:700;margin:0}
#dr-home dialog{margin:auto;width:min(94vw,1100px);max-height:94dvh;padding:0;background:#072237;color:white;border:0;border-radius:18px}
#dr-home dialog::backdrop{background:#031423e8}
#dr-home dialog button{height:46px;width:46px;font-size:24px;border-radius:50%;background:#ffffff18}
#dr-home dialog button:hover{background:#087d9b}
#dr-home dialog button[hidden]{display:none}
#dr-home dialog img{width:100%;height:68vh;height:68dvh;object-fit:contain;background:#031423}
@media(max-width:820px){
 #dr-home .dr-body{grid-template-columns:1fr;margin-top:20px;gap:22px}
 #dr-home .dr-grid{height:clamp(235px,52vw,350px);gap:6px;border-radius:16px}
}
@media(max-width:580px){
 #dr-home{padding-top:20px}
 #dr-home .dr-top{margin:14px 0 18px}
 #dr-home .dr-edit{width:100%}
 #dr-home .dr-grid{height:78vw;grid-template-columns:1fr 1fr;grid-template-rows:2fr 1fr}
 #dr-home .dr-grid a:first-child{grid-column:span 2;grid-row:span 1}
 #dr-home .dr-grid[data-n="1"] a{grid-column:1;grid-row:span 2}
 #dr-home .dr-grid[data-n="2"]{height:54vw}
 #dr-home .dr-grid[data-n="2"] a{grid-column:span 1;grid-row:span 2}
 #dr-home .dr-count{right:7px;bottom:7px;font-size:12px;padding:7px 9px}
 #dr-home .dr-stat{font-size:11px}
 #dr-home .dr-stats{padding:14px 0}
}
@media(prefers-reduced-motion:no-preference){
 #dr-home .dr-grid img{transition:transform .35s}
 #dr-home .dr-grid a:hover img{transform:scale(1.035)}
}
</style>

<section id="dr-home" data-host>
    <nav aria-label="Listing navigation" class="flex flex-wrap items-center justify-between gap-3 text-sm font-bold">
        @include('owner.dashboard-link')
        <span class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-xs {{ $live ? 'bg-emerald-50 text-emerald-800' : ($house->is_published ? 'bg-amber-50 text-amber-900' : 'bg-slate-100 text-slate-700') }}">
            <span aria-hidden="true">●</span> {{ $live ? 'Published' : ($house->is_published ? 'In review' : 'Draft') }}
        </span>
    </nav>
    @include('owner.houses.notice')
    <header class="dr-top">
        <div class="min-w-0">
            <h1>{{ $house->title }}</h1>
            @include('owner.houses.moderation')
            <p class="mt-2 flex items-center gap-2 text-sm text-slate-600">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#087D9B" stroke-width="1.8" aria-hidden="true"><path d="M12 22s8-8 8-13a8 8 0 1 0-16 0c0 5 8 13 8 13Z"/><circle cx="12" cy="9" r="3"/></svg>
                <span>{{ $house->address }} · {{ $house->neighborhood?->name ?? 'Al Hoceima' }}</span>
            </p>
        </div>

        @can('manage-house', $house)
            <a class="dr-edit" href="{{ route('owner.houses.edit',$house) }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true"><path d="M4 16 17 3l4 4L8 20l-5 1zM14 6l4 4"/></svg>
                Edit home
            </a>
        @endcan
    </header>

    @if($count)
        <div class="dr-grid" data-n="{{ $count }}">
            @foreach($gallery->take(3) as $photo)
                <a href="{{ asset($photo->path) }}" aria-label="Open photo {{ $loop->iteration }} of {{ $count }}">
                    <img src="{{ asset($photo->path) }}" alt="{{ $house->title }} · {{ $loop->iteration }}">
                    @if($loop->last)
                        <span class="dr-count">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M1 1h6v6H1zM9 1h6v6H9zM1 9h6v6H1zM9 9h6v6H9z"/></svg>
                            {{ $count }} {{ $count === 1 ? 'photo' : 'photos' }}
                        </span>
                    @endif
                </a>
            @endforeach
        </div>
        <dialog aria-label="Home gallery">
            <div class="flex items-center justify-between p-3">
                <strong class="pl-2" aria-live="polite"></strong>
                <form method="dialog"><button aria-label="Close gallery">×</button></form>
            </div>
            <img alt="">
            <div class="flex justify-center gap-4 p-3">
                <button type="button" data-prev aria-label="Previous photo">←</button>
                <button type="button" data-next aria-label="Next photo">→</button>
            </div>
        </dialog>
        <div hidden>
            @foreach($gallery as $photo)
                <span data-full="{{ asset($photo->path) }}"></span>
            @endforeach
        </div>
    @else
        <p class="rounded-2xl bg-slate-100 p-8 text-center">No photos yet. Select Edit home to add your first photo.</p>
    @endif

    <div class="dr-body">
        <div class="min-w-0">
            <div class="dr-stats">
                @foreach($stats as [$label,$value,$path])
                    <div class="dr-stat">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#087D9B" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $path }}"/></svg>
                        <strong>{{ $value }}</strong>{{ $label }}
                    </div>
                @endforeach
            </div>
            <h2 class="mt-7">About this {{ strtolower($house->type) }}</h2>
            <p class="mt-3 whitespace-pre-line leading-7 text-slate-600">{{ $house->description }}</p>
            <h2 class="mt-7 border-t border-slate-200 pt-6">Amenities</h2>
            <ul class="mt-4 flex flex-wrap gap-3">
                @forelse($house->amenities as $item)
                    <li class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold">
                        <svg width="17" height="17" viewBox="0 0 24 24" stroke="#087D9B" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" fill="none" aria-hidden="true"><path d="m4 12 5 5 11-11"/></svg>{{ $item->name }}
                    </li>
                @empty
                    <li class="text-slate-600">No amenities selected.</li>
                @endforelse
            </ul>
        </div>
        <aside class="dr-rates">
            <h2>Pricing & stay</h2>
            <p class="mt-4 border-b border-white/20 pb-5"><strong class="text-3xl font-extrabold tracking-tight text-[#25CDF7]">{{ $money($house->price_per_night) }}</strong> <span class="font-bold">MAD</span> / night</p>
            <dl>
                @if($house->summer_price_per_night !== null)
                    <div class="dr-row"><dt>July & August</dt><dd>{{ $money($house->summer_price_per_night) }} MAD / night</dd></div>
                @endif
                @if($house->monthly_price !== null)
                    <div class="dr-row"><dt>Monthly rate</dt><dd>{{ $money($house->monthly_price) }} MAD</dd></div>
                @endif
                <div class="dr-row"><dt>Cleaning fee</dt><dd>{{ $money($house->cleaning_fee) }} MAD</dd></div>
                <div class="dr-row"><dt>Minimum stay</dt><dd>{{ $house->min_nights }} {{ $house->min_nights == 1 ? 'night' : 'nights' }}</dd></div>
            </dl>
        </aside>
    </div>
    @can('manage-house', $house)
        <div class="mt-10 border-t border-slate-200 pt-5">
            <button id="open-delete-home" type="button" aria-haspopup="dialog" class="rounded-full border border-red-200 px-5 py-3 font-bold text-red-700 hover:bg-red-50">Delete home</button>
        </div>
    @endcan
</section>
@can('manage-house', $house)
    <dialog id="delete-home" aria-labelledby="delete-title" aria-describedby="delete-warning"
        class="m-auto max-h-[92dvh] w-[92%] max-w-lg overflow-y-auto rounded-3xl bg-white p-5 text-[#072237] shadow-2xl backdrop:bg-slate-950/60 backdrop:backdrop-blur-sm sm:p-7">
        <div class="flex items-center justify-between">
            <span class="grid size-14 place-items-center rounded-full bg-rose-50 text-rose-600">
                <svg id="delete-icon" aria-hidden="true" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7m4-7v7"/></svg>
            </span>
            <button type="button" data-dismiss aria-label="Close warning" class="size-11 rounded-full text-2xl text-slate-500 hover:bg-slate-100">×</button>
        </div>
        <h2 id="delete-title" class="my-4 text-2xl font-extrabold tracking-tight sm:text-3xl">Delete this home?</h2>
        <div class="flex items-center gap-4 rounded-2xl bg-slate-50 p-2">
            <img src="{{ asset($gallery->first()?->path ?: 'houses/default.jpg') }}" alt="" class="h-20 w-24 shrink-0 rounded-xl object-cover sm:w-32">
            <div class="min-w-0 break-words">
                <strong class="text-lg">{{ $house->title }}</strong>
                <p class="text-sm text-slate-600">{{ $house->neighborhood?->name ? $house->neighborhood->name.', ' : '' }}Al Hoceima</p>
            </div>
        </div>
        <p id="delete-warning" class="my-4">This will permanently delete this listing and its photos, and remove it from everyone’s favorites.
            <strong class="mt-1 block text-red-700">This action cannot be undone.</strong>
        </p>
        <form method="POST" action="{{ route('owner.houses.destroy',$house) }}">
            @csrf
            @method('DELETE')
            <label class="flex cursor-pointer items-center gap-3 py-2 font-semibold">
                <input type="checkbox" autocomplete="off" class="size-5 shrink-0 rounded border-slate-400 text-red-700 focus:ring-red-600" required>
                I understand and want to delete this home.
            </label>
            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                <button type="button" autofocus data-dismiss class="min-h-12 rounded-full border border-slate-300 font-bold hover:bg-slate-50">Cancel</button>
                <button type="submit" disabled class="flex min-h-12 items-center justify-center gap-2 rounded-full bg-red-700 font-bold text-white enabled:hover:bg-red-800 disabled:cursor-not-allowed disabled:opacity-50">
                    <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><use href="#delete-icon"/></svg>
                    Delete home
                </button>
            </div>
        </form>
    </dialog>
    <script>
    (() => {
        const dialog = document.getElementById('delete-home');
        const checkbox = dialog.querySelector('[type=checkbox]');
        const submit = dialog.querySelector('[type=submit]');
        document.getElementById('open-delete-home').addEventListener('click', () => {
            checkbox.checked = false;
            submit.disabled = true;
            dialog.showModal();
        });
        checkbox.addEventListener('change', () => submit.disabled = !checkbox.checked);
        dialog.querySelectorAll('[data-dismiss]').forEach(button => {
            button.addEventListener('click', () => dialog.close());
        });
    })();
    </script>
@endcan
<script>
(() => {
    const root = document.getElementById('dr-home');
    const modal = root.querySelector('dialog');
    if (!modal?.showModal) return;
    const urls = [...root.querySelectorAll('[data-full]')].map(el => el.dataset.full);
    let current = 0;
    function display(index) {
        current = (index + urls.length) % urls.length;
        const text = 'Photo ' + (current + 1) + ' of ' + urls.length;
        modal.querySelector('img').src = urls[current];
        modal.querySelector('img').alt = text;
        modal.querySelector('strong').textContent = text;
    }
    root.querySelectorAll('.dr-grid a').forEach((link,i) => link.addEventListener('click', e => {
        if (e.ctrlKey || e.metaKey || e.shiftKey) return;
        e.preventDefault();
        display(i);
        modal.showModal();
    }));
    if (urls.length === 1) modal.querySelector('[data-prev]').parentElement.style.display = 'none';
    modal.querySelector('[data-prev]').onclick = () => display(current - 1);
    modal.querySelector('[data-next]').onclick = () => display(current + 1);
    modal.addEventListener('keydown', e => {
        if (e.key === 'ArrowLeft') display(current - 1);
        if (e.key === 'ArrowRight') display(current + 1);
    });
})();
</script>
@endsection
