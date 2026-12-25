@php($isAdmin = auth()->user()->role === 'admin')
<a href="{{ route($isAdmin ? 'owner.houses.index' : 'owner.dashboard') }}"
   class="group inline-flex min-h-11 items-center gap-3 rounded-full border border-slate-300 bg-white py-1.5 pl-2 pr-5 text-sm font-extrabold text-[#072237] shadow-sm transition-colors hover:border-cyan-600 focus-visible:ring-2 focus-visible:ring-cyan-700">
    <span class="grid size-8 place-items-center rounded-full bg-cyan-100 text-[#087D9B] motion-safe:transition-transform motion-safe:group-hover:-translate-x-0.5">
        <svg aria-hidden="true" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 12H4m7-7-7 7 7 7"/></svg>
    </span>
    {{ $isAdmin ? 'Manage homes' : 'Owner dashboard' }}
</a>