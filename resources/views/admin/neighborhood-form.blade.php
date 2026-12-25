@php
    $editing = $record !== null;
    $mode = $editing ? 'edit' : 'create';
    $retry = $errors->any() && old('area_form')===$mode
        && (!$editing || ((int) old('record_id')===$record->id && old('version')===$version));
    $value = fn($key) => $retry && is_scalar(old($key)) ? old($key) : ($record?->$key ?? '');
@endphp
<details class="an-popup" @if($retry) open @endif>
    <summary class="an-primary">
        @if($editing)
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="m4 16 13-13 4 4L8 20H4zM14 6l4 4"/></svg>
            Edit neighborhood
        @else
            <span aria-hidden="true" class="text-2xl">+</span> Add neighborhood
        @endif
    </summary>
    <form method="POST" enctype="multipart/form-data" class="an-form" action="{{ $editing ? route('admin.neighborhoods.update',$record->id) : route('admin.neighborhoods.store') }}">
        @csrf
        <input type="hidden" name="area_form" value="{{ $mode }}">
        @if($editing)
            @method('PATCH')
            <input type="hidden" name="version" value="{{ $version }}">
            <input type="hidden" name="record_id" value="{{ $record->id }}">
        @endif
        <h2>{{ $editing ? 'Edit neighborhood' : 'Add neighborhood' }}</h2>
        @if($retry)
            <p role="alert" class="mt-3 rounded-xl bg-red-50 p-3 text-sm text-red-900">{{ $errors->first() }} Reselect any new photo.</p>
        @endif
        <label>Neighborhood name
            <input type="text" name="name" required maxlength="100" value="{{ $value('name') }}" placeholder="Mirador">
        </label>
        <label>Distance to the beach (km)
            <input type="number" name="beach_distance_km" min="0" max="999.9" step="0.1" required value="{{ $value('beach_distance_km') }}" placeholder="1.2">
        </label>
        <label>Description
            <textarea required name="description" rows="3" maxlength="2000" placeholder="Describe the area for guests">{{ $value('description') }}</textarea>
        </label>
        <label>Cover photo {{ $editing?'(optional)':'' }}
            <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" @required(!$editing)>
        </label>
        <p class="mt-1 text-sm text-slate-600">JPG, PNG or WebP · Up to 2 MB. {{ $editing?'Leave empty to keep the current image.':'' }}</p>
        <img data-preview alt="Cover preview" class="mt-3 h-36 w-full rounded-xl object-cover" @if($editing) src="{{ $record->image }}" @else hidden @endif>
        <div class="an-actions">
            <button hidden type="button" class="an-secondary" data-cancel>Cancel</button>
            <button class="an-primary" type="submit">{{ $editing?'Save changes':'Add neighborhood' }}</button>
        </div>
    </form>
</details>
