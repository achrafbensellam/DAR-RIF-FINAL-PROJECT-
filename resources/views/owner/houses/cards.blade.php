        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse($houses as $house)
                <article data-listing class="min-w-0 rounded-3xl border border-slate-200 bg-white p-3 shadow-sm">
                    <div class="relative">
                        <img src="{{ asset($house->photos->sortBy('position')->first()?->path ?: 'houses/default.jpg') }}"
                            alt="" loading="lazy" class="aspect-[16/10] w-full rounded-2xl object-cover">
                        <div class="absolute left-3 top-3">@include('owner.houses.status')</div>
                    </div>
                    <div class="p-2 pt-4">
                        <h3 class="truncate text-xl font-extrabold">{{ $house->title }}</h3>
                        <p class="mt-1 truncate text-sm text-slate-600">{{ $house->neighborhood?->name }} ·
                            {{ $house->max_guests }} guests</p>
                        <p class="my-4 font-extrabold">{{ number_format($house->price_per_night, 2) }} MAD <span
                                class="text-sm font-medium text-slate-500">/ night</span></p>
                        @can('manage-house', $house)
                            <div class="flex gap-2 text-center text-sm font-bold">
                                <a href="{{ route('owner.houses.show', $house) }}"
                                    class="flex-1 rounded-full bg-slate-100 py-3 hover:bg-slate-200">Details</a>
                                <a href="{{ route('owner.houses.edit', $house) }}"
                                    class="flex-1 rounded-full bg-[#072237] py-3 text-white hover:bg-[#087D9B]">Edit home</a>
                            </div>
                        @endcan
                    </div>
                </article>
            @empty
                <p class="col-span-full rounded-2xl border border-dashed border-slate-300 p-8 text-center">No homes here
                    yet. {{ $filter === 'all' ? 'Add your first home to get started.' : 'Try another status.' }}</p>
            @endforelse
        </div>
        <div class="mt-6">{{ $houses->links() }}</div>
