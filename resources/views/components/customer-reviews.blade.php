@props(['reviews'])

<section id="reviews" data-reviews aria-labelledby="reviews-title" class="scroll-mt-28 bg-[#f4f9fc] py-12 text-[#072237] md:py-16 lg:py-20">
    <div class="mx-auto w-[92%] max-w-[1360px]">
        <div class="mb-7 flex flex-wrap items-end justify-between gap-5">
            <div>
                <p class="mb-2 flex items-center gap-2 text-xs font-bold uppercase tracking-[0.18em] text-cyan-800">
                    <span class="h-0.5 w-7 bg-[#25cdf7]"></span> Customer reviews
                </p>
                <h2 id="reviews-title" class="text-3xl font-extrabold tracking-tight sm:text-4xl">What our guests say</h2>
            </div>
            <div data-controls hidden>
                <div class="flex items-center gap-2">
                    <span data-counter aria-live="polite" class="mr-3 text-sm font-semibold text-slate-600"></span>
                    <button type="button" data-prev aria-label="Previous reviews" aria-controls="guest-list"
                        class="grid h-11 w-11 cursor-pointer place-items-center rounded-full border border-slate-300 bg-white hover:border-cyan-600 disabled:cursor-default disabled:opacity-40">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 12H4m7-7-7 7 7 7"/></svg>
                    </button>
                    <button type="button" data-next aria-label="Next reviews" aria-controls="guest-list"
                        class="grid h-11 w-11 cursor-pointer place-items-center rounded-full bg-[#072237] text-white hover:bg-cyan-800 disabled:cursor-default disabled:opacity-40">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 12h16m-7-7 7 7-7 7"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <div id="guest-list" tabindex="0" role="region" aria-label="Guest comments" dir="ltr"
            class="flex snap-x snap-mandatory gap-5 overflow-x-auto overscroll-x-contain pb-3 focus-visible:outline-cyan-700 [scrollbar-width:thin]">
            @forelse ($reviews as $review)
                @php
                    $name = explode(' ', trim((string) $review->user?->name))[0] ?: 'Guest';
                    $photo = ltrim((string) $review->user?->photo, '/');
                    $avatar = null;
                    if ($photo !== '' && !str_contains($photo, '..')) {
                        foreach ([$photo, 'storage/'.$photo] as $candidate) {
                            if (is_file(public_path($candidate))) {
                                $avatar = asset($candidate);
                                break;
                            }
                        }
                    }
                @endphp
                <figure data-review class="flex w-full min-w-0 shrink-0 snap-start flex-col rounded-3xl border border-slate-200 bg-white p-6 md:w-[calc(50%_-_10px)] lg:p-8 xl:w-[calc((100%_-_40px)/3)]">
                    <div class="mb-4 flex items-center justify-between">
                        <div class="flex gap-1" role="img" aria-label="{{ $review->rating }} out of 5 stars">
                            @for ($star = 1; $star <= 5; $star++)
                                <svg aria-hidden="true" viewBox="0 0 24 24" class="h-5 w-5 {{ $star <= $review->rating ? 'fill-amber-400' : 'fill-slate-200' }}">
                                    <path d="M12 1.8l3.1 6.35 7 1-5.05 4.94 1.2 6.98L12 17.8l-6.25 3.27 1.2-6.98L1.9 9.15l7-1Z"/>
                                </svg>
                            @endfor
                        </div>
                        <svg aria-hidden="true" viewBox="0 0 44 34" class="h-8 w-10 fill-cyan-100"><path d="M0 34V21C0 10 6 3 17 0v7c-6 2-8 5-8 10h9v17H0Zm25 0V21c0-11 6-18 17-21v7c-6 2-8 5-8 10h9v17H25Z"/></svg>
                    </div>
                    <blockquote class="mb-7 flex-1">
                        <p data-comment dir="auto" class="whitespace-pre-line text-base font-medium leading-7 [overflow-wrap:anywhere]">{{ $review->comment }}</p>
                        <button type="button" hidden data-expand aria-expanded="false" class="min-h-[44px] cursor-pointer text-sm font-bold text-cyan-800 underline underline-offset-4">Read more</button>
                    </blockquote>
                    <figcaption class="flex items-center gap-3 border-t border-slate-100 pt-5">
                        <span aria-hidden="true" class="relative grid h-12 w-12 shrink-0 place-items-center overflow-hidden rounded-full bg-[#e0f7fd] font-extrabold text-cyan-900">
                            {{ mb_strtoupper(mb_substr($name, 0, 1)) }}
                            @if ($avatar)
                                <img src="{{ $avatar }}" alt="" loading="lazy" class="absolute inset-0 h-full w-full object-cover">
                            @endif
                        </span>
                        <div class="min-w-0">
                            <p dir="auto" class="truncate font-bold">{{ $name }}</p>
                            <p class="text-sm text-slate-500">{{ $review->created_at?->format('M Y') }}</p>
                        </div>
                    </figcaption>
                </figure>
            @empty
                <p class="w-full rounded-2xl border border-slate-200 bg-white p-6 text-slate-600">No reviews yet. Guest comments will appear here after the first review.</p>
            @endforelse
        </div>
    </div>
</section>
