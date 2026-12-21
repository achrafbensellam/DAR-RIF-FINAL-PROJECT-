@props(['name'])
@php
    $icons = [
        'wifi' => 'M2 8q10-9 20 0M5 12q7-6 14 0M8 16q4-4 8 0M12 20h.01',
        'parking' => 'M4 3h16v18H4zM10 17V7h3a3 3 0 1 1 0 6h-3',
        'air conditioning' => 'M12 2v20M3 7l18 10M3 17 21 7M9 4l3 3 3-3M9 20l3-3 3 3M3 11l4-1-1-4m12 12-1-4 4-1',
        'kitchen' => 'M3 3v6q0 3 4 3t4-3V3M7 3v18M20 21V3q-5 3-5 11h5',
        'television' => 'M2 4h20v14H2zM8 21h8',
        'washing machine' => 'M4 2h16v20H4zM4 7h16M7 4.5h1M17 14a5 5 0 1 1-10 0 5 5 0 1 1 10 0',
        'balcony' => 'M2 12h20M4 12v9h16v-9M7 12V4h10v8M9 12v9m6-9v9',
        'sea view' => 'M2 15q2-2 5 0t5 0 5 0 5 0M2 20q2-2 5 0t5 0 5 0 5 0M7 11a5 5 0 0 1 10 0M12 2v1',
        'swimming pool' => 'M2 16q2-2 5 0t5 0 5 0 5 0M2 21q2-2 5 0t5 0 5 0 5 0M6 14V5a2 2 0 0 1 4 0M15 14V5a2 2 0 0 1 4 0M6 8h9M6 12h9',
        'elevator' => 'M3 3h18v18H3zM8 16V8l-3 3m3-3 3 3m5-3v8l-3-3m3 3 3-3',
        'hot water' => 'M12 2Q5 10 5 14a7 7 0 0 0 14 0q0-4-7-12ZM9 14q0 3 3 3',
        'refrigerator' => 'M5 2h14v19H5zM5 10h14M8 6v1m0 6v2',
    ];
    $path = $icons[strtolower(trim($name))] ?? 'M4 12l5 5L20 6';
@endphp
<span class="inline-flex items-center gap-1.5 rounded-lg bg-cyan-50 px-2.5 py-1.5 text-xs font-semibold text-cyan-900">
    <svg class="h-4 w-4 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $path }}"/></svg> {{ $name }}
</span>
