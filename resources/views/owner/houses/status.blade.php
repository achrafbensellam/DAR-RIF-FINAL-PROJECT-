<span class="inline-flex items-center gap-2 rounded-full bg-white px-3 py-1.5 text-xs font-bold shadow-sm">
    <span class="h-2 w-2 rounded-full {{ !$house->is_published ? 'bg-slate-400' : ($house->is_approved ? 'bg-emerald-500' : 'bg-amber-500') }}"></span>
    {{ !$house->is_published ? 'Draft' : ($house->is_approved ? 'Published' : 'In review') }}
</span>
