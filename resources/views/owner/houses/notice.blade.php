@if (session('success'))
    <div data-house-toast class="fixed inset-x-4 top-24 z-[80] mx-auto flex max-w-sm items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-950 shadow-lg sm:left-auto sm:right-6 sm:w-96">
        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-emerald-700 text-white">
            <svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                <path d="m5 12 4 4 10-10"/>
            </svg>
        </span>
        <div role="status" class="min-w-0 flex-1 self-center">
            <strong class="block text-base font-extrabold">{{ session('success') }}</strong>
            @if(session('house_review_sent'))
                <p class="mt-1 text-sm leading-5">Your home is waiting for admin approval.</p>
            @endif
        </div>
        <button type="button" aria-label="Dismiss notification" class="-m-1 grid h-11 w-11 shrink-0 place-items-center rounded-full text-xl hover:bg-emerald-100 focus-visible:outline-2">×</button>
    </div>
    <script>
        (() => {
            const toast = document.currentScript.previousElementSibling;
            const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            let timer;
            function dismiss() {
                clearTimeout(timer);
                if (reduced || !toast.animate) return toast.remove();
                toast.animate([{opacity:1}, {opacity:0, transform:'translateY(-8px)'}],
                    {duration:180, fill:'forwards'}).onfinish = () => toast.remove();
            }
            function schedule() {
                clearTimeout(timer);
                if (!toast.matches(':hover, :focus-within')) timer = setTimeout(dismiss, 5000);
            }
            toast.querySelector('button').onclick = dismiss;
            toast.onmouseenter = toast.onfocusin = () => clearTimeout(timer);
            toast.onmouseleave = toast.onfocusout = () => setTimeout(schedule, 0);
            if (!reduced && toast.animate) {
                toast.animate([{opacity:0, transform:'translateY(-12px)'}, {opacity:1, transform:'none'}],
                    {duration:250, easing:'ease-out'});
            }
            window.addEventListener('pagehide', () => toast.remove(), {once:true});
            schedule();
        })();
    </script>
@endif
@error('house')
    <p role="alert" class="my-4 rounded-xl bg-red-50 p-4 text-red-800">{{ $message }}</p>
@enderror
