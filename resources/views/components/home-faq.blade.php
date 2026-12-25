@php
    $questions = [
        'Where should I stay in Al Hoceima?' =>
            'Stay near Quemado Beach for easy access to the sea, or choose the city center to be close to cafés, shops and restaurants.',
        'How do I book a stay on DarRif?' =>
            'Sign in, open a home you like and select your dates and guest count. Review the total, then choose “Request to book”. You can track the host’s response in Trips.',
        'Can I find a home with a sea view?' =>
            'Look for a sea view in the listing description. Check the photos to see whether the view is from a bedroom, a balcony or a shared terrace.',
        'Which homes are suitable for families?' =>
            'Check the guest limit and the number of beds and bedrooms. If you’re traveling with young children, look through the photos for stairs and balconies and check the amenities for a kitchen or washing machine.',
        'How can I check what’s included in a stay?' =>
            'Open the listing and check the amenities for features like Wi-Fi, parking and air conditioning. Select your dates to see the price breakdown before you send a request.',
        'Can I change or cancel my booking?' =>
            'Open Trips and select your booking to see whether you can cancel. If you need different dates, check availability and review the cancellation terms before canceling and sending a new request.',
    ];
@endphp

<section id="faq" aria-labelledby="faq-title" class="bg-white pb-14 pt-4 md:pb-20 lg:pb-28 lg:pt-10">
    <div class="mx-auto grid w-[90%] max-w-[1280px] gap-6 lg:grid-cols-[36%_1fr] lg:gap-[5%]">
        <div>
            <h2 id="faq-title" class="font-[family-name:var(--font-heading)] text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl lg:text-[clamp(2rem,3.15vw,2.875rem)]">
                Frequently asked questions<span class="text-[#00c5cd]">.</span>
            </h2>
            <img src="{{ asset('images/faq-coast.png') }}" width="1672" height="941" alt=""
                loading="lazy" decoding="async" class="mt-16 hidden w-full lg:block">
        </div>

        <div class="lg:-mt-4">
            @foreach ($questions as $question => $answer)
                <details name="home-faq" class="group border-b border-slate-300" @if ($loop->first) open @endif>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 py-4 font-[family-name:var(--font-heading)] text-base font-extrabold hover:text-cyan-800 focus-visible:outline-cyan-600 sm:text-lg xl:text-xl [&::-webkit-details-marker]:hidden">
                        {{ $question }}
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"
                            class="h-5 w-5 shrink-0 group-open:rotate-180 group-open:text-[#00b9c2] motion-safe:transition-transform">
                            <path d="m4 8 8 8 8-8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </summary>
                    <p class="pb-5 leading-relaxed text-slate-700 sm:pr-9 sm:text-lg sm:leading-relaxed">{{ $answer }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>

<style>
    @media (prefers-reduced-motion: no-preference) {
        #faq details::details-content {
            interpolate-size: allow-keywords;
            overflow: clip;
            transition: height 220ms ease, content-visibility 220ms allow-discrete;
        }
        #faq details:not([open])::details-content { height: 0; }
        #faq details[open]::details-content { height: auto; }
    }
</style>
