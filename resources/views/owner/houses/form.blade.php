@extends('layouts.main')
@section('content')
@php
    $editing = $house->exists;
    $input = 'mt-2 block min-h-12 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-base font-normal text-[#072237] focus:border-[#087D9B] focus:ring-[#087D9B]';
    $panel = 'mt-5 grid min-w-0 gap-5 rounded-3xl border border-slate-200 bg-white p-5 sm:grid-cols-2 sm:p-8';
    $selected = (array) old('amenities', session()->hasOldInput() ? [] : ($editing ? $house->amenities->modelKeys() : []));
@endphp
<section data-host class="mx-auto w-[92%] max-w-4xl py-9 text-[#072237]">
    <a class="font-bold text-[#087D9B]" href="{{ route('owner.houses.index') }}">← Manage homes</a>
    <h1 class="mt-5 text-3xl font-extrabold tracking-tight sm:text-4xl">{{ $editing ? 'Edit home' : 'Add a home' }}</h1>
    @if($errors->any())
        <p role="alert" class="mt-4 rounded-xl bg-red-50 p-4 text-red-800">Check the highlighted fields and reselect any new photos.</p>
    @endif
    <form method="POST" enctype="multipart/form-data" action="{{ $editing ? route('owner.houses.update',$house) : route('owner.houses.store') }}" class="text-sm font-semibold">
        @csrf
        @if($editing)
            @method('PUT')
        @endif
        <div class="{{ $panel }}">
            <h2 class="text-xl font-extrabold sm:col-span-2">Home details</h2>
            @foreach(['title'=>'Listing title','type'=>'Property type','address'=>'Street address'] as $key=>$label)
                <label class="min-w-0">{{ $label }}
                    <input required type="text" name="{{ $key }}" value="{{ old($key,$house->$key) }}" class="{{ $input }}" maxlength="{{ $key === 'type' ? 50 : 255 }}">
                    @error($key)<span class="text-red-700">{{ $message }}</span>@enderror
                </label>
            @endforeach
            <label>Neighborhood
                <select required class="{{ $input }}" name="neighborhood_id">
                    <option value="">Select an area</option>
                    @foreach($areas as $area)
                        <option value="{{ $area->id }}" @selected(old('neighborhood_id',$house->neighborhood_id)==$area->id)>{{ $area->name }}</option>
                    @endforeach
                </select>
                @error('neighborhood_id')<span class="text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="sm:col-span-2">Description
                <textarea required rows="4" maxlength="5000" class="{{ $input }}" name="description">{{ old('description',$house->description) }}</textarea>
                @error('description')<span class="text-red-700">{{ $message }}</span>@enderror
            </label>
        </div>
        @foreach([
            'Capacity'=>['rooms'=>'Rooms','beds'=>'Beds','bathrooms'=>'Bathrooms','max_guests'=>'Maximum guests'],
            'Rates in MAD'=>['price_per_night'=>'Nightly rate','summer_price_per_night'=>'July & August / night (optional)','monthly_price'=>'Monthly rate (optional)','cleaning_fee'=>'Cleaning fee','min_nights'=>'Minimum nights']
        ] as $heading=>$fields)
            <div class="{{ $panel }}">
                <h2 class="text-xl font-extrabold sm:col-span-2">{{ $heading }}</h2>
                @foreach($fields as $key=>$label)
                    @php
                        $whole = $heading === 'Capacity' || $key === 'min_nights';
                        $default = match($key){ 'cleaning_fee'=>0, 'min_nights'=>2, default=>null };
                    @endphp
                    <label class="min-w-0">{{ $label }}
                        <input type="number" name="{{ $key }}" class="{{ $input }}" value="{{ old($key,$house->$key ?? $default) }}"
                            min="{{ $whole ? 1 : ($key==='cleaning_fee' ? 0 : 0.01) }}" step="{{ $whole ? 1 : '0.01' }}"
                            @required(!in_array($key,['summer_price_per_night','monthly_price']))>
                        @error($key)<span class="text-red-700">{{ $message }}</span>@enderror
                    </label>
                @endforeach
            </div>
        @endforeach
        <div class="{{ $panel }}">
            <h2 class="text-xl font-extrabold sm:col-span-2">Amenities</h2>
            @foreach($amenities as $item)
                <label class="flex min-h-11 cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-3 has-[:checked]:bg-cyan-50">
                    <input class="rounded text-[#087D9B]" type="checkbox" name="amenities[]" value="{{ $item->id }}" @checked(in_array($item->id,$selected))>
                    {{ $item->name }}
                </label>
            @endforeach
            @error('amenities')<span class="text-red-700">{{ $message }}</span>@enderror
            @error('amenities.*')<span class="text-red-700">{{ $message }}</span>@enderror
        </div>
        <div class="{{ $panel }}">
            <div class="min-w-0 sm:col-span-2">
                <h2 class="text-xl font-extrabold">Photos</h2>
                @if($editing && $house->photos->isNotEmpty())
                    <div class="my-3 grid grid-cols-3 gap-2">
                        @foreach($house->photos->sortBy('position') as $photo)
                            <img src="{{ asset($photo->path) }}" class="aspect-video w-full rounded-xl object-cover" alt="Current photo {{ $loop->iteration }}">
                        @endforeach
                    </div>
                    <p class="mb-2 text-amber-900">New photos replace the whole gallery. Leave empty to keep these photos.</p>
                @endif
                <label class="block">Up to 6 photos · JPG, PNG or WebP · 2 MB each
                    <input type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/webp" class="mt-3 block w-full rounded-xl border border-dashed border-slate-300 p-3 file:mr-2 file:rounded-full file:border-0 file:bg-cyan-50 file:px-4 file:py-3">
                </label>
                <div data-preview class="mt-3 grid grid-cols-3 gap-2"></div>
                @foreach($errors->get('photos.*') as $messages)
                    <p class="text-red-700">{{ implode(' ', $messages) }}</p>
                @endforeach
                @error('photos')<span class="text-red-700">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="mt-6 rounded-3xl bg-[#072237] p-6 text-white">
            <label class="flex items-center gap-3 text-base">
                <input type="hidden" name="is_published" value="0">
                <input type="checkbox" class="rounded text-[#087D9B]" name="is_published" value="1" @checked(old('is_published',$house->is_published))>
                Request publication
            </label>
            @error('is_published')<p class="text-red-200">{{ $message }}</p>@enderror
            <p class="my-4 font-normal text-slate-200">Unchecked homes stay private. Owner edits require a new admin review before publication.</p>
            <button class="min-h-12 w-full rounded-full bg-[#25CDF7] px-7 font-extrabold text-[#072237] hover:bg-cyan-300 sm:w-auto">{{ $editing ? 'Save changes' : 'Create home' }}</button>
        </div>
    </form>
</section>
@endsection
