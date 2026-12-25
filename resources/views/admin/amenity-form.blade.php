@php
    $editing = $record !== null;
    $mode = $editing ? 'edit' : 'create';
    $retry = $errors->any() && old('amenity_form')===$mode
        && (!$editing || ((int) old('record_id')===$record->id && old('version')===$version));
    $value = fn($key) => $retry && is_scalar(old($key)) ? old($key) : ($record?->$key ?? '');
@endphp
<details class="am-popup" @if($retry) open @endif>
    <summary class="am-primary">
        @if($editing)
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="m4 16 13-13 4 4L8 20H4zM14 6l4 4"/></svg>
            Edit amenity
        @else
            <span aria-hidden="true" class="text-2xl">+</span> Add amenity
        @endif
    </summary>
    <form method="POST" class="am-form" action="{{ $editing ? route('admin.amenities.update',$record->id) : route('admin.amenities.store') }}">
        @csrf
        <input type="hidden" name="amenity_form" value="{{ $mode }}">
        @if($editing)
            @method('PATCH')
            <input type="hidden" name="version" value="{{ $version }}">
            <input type="hidden" name="record_id" value="{{ $record->id }}">
        @endif
        <h2>{{ $editing ? 'Edit amenity' : 'Add amenity' }}</h2>
        @if($retry)
            <p role="alert" class="mt-3 rounded-xl bg-red-50 p-3 text-sm text-red-900">{{ $errors->first() }}</p>
        @endif
        <label>Amenity name
            <input type="text" name="name" required maxlength="80" value="{{ $value('name') }}" placeholder="Wi-Fi">
        </label>
        @php
            $picked = $retry && isset($icons[$value('icon')]) ? $value('icon') : ($record?->symbol ?? 'check');
        @endphp
        <fieldset class="my-4">
            <legend class="mb-2 text-sm font-bold">Choose an icon</legend>
            <div class="am-grid">
                @foreach($icons as $slug=>[$caption,$path])
                    <label title="{{ $caption }}">
                        <input class="sr-only" type="radio" name="icon" value="{{ $slug }}" required @checked($picked===$slug)>
                        <span><svg aria-hidden="true"><use href="#am-i-{{ $slug }}"/></svg>{{ $caption }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>
        <span class="am-chip" data-preview><svg aria-hidden="true"><use href="#am-i-{{ $picked }}"/></svg><b>{{ $value('name') ?: 'Preview' }}</b></span>
        <div class="am-actions">
            <button hidden type="button" class="am-secondary" data-cancel>Cancel</button>
            <button class="am-primary" type="submit">{{ $editing?'Save changes':'Add amenity' }}</button>
        </div>
    </form>
</details>
