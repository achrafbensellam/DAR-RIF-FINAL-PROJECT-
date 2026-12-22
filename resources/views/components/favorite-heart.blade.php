@php
    $viewer = auth()->user();
    $canSave = $viewer && $viewer->role === 'client' && !$viewer->is_blocked;
    $isSaved = false;
    if ($canSave) {
        if (isset($onFavorites) && $onFavorites) {
            $isSaved = true;
        } else {
            // One lookup per request for the entire homepage or rental list.
            $cacheKey = 'darrif.saved.'.$viewer->id;
            $savedMap = request()->attributes->get($cacheKey);
            if ($savedMap === null) {
                $savedMap = array_fill_keys(\Illuminate\Support\Facades\DB::table('house_user')
                    ->where('user_id',$viewer->id)->pluck('house_id')->all(),true);
                request()->attributes->set($cacheKey,$savedMap);
            }
            $isSaved = isset($savedMap[$house->id]);
        }
    }
@endphp
@if($canSave)
    <form method="POST" action="{{ route('favorites.update',$house->id) }}"
          data-save-home="{{ $house->id }}" class="absolute right-3 top-3 z-10">
        @csrf
        @method('PUT')
        <input type="hidden" name="saved" value="{{ $isSaved ? '0' : '1' }}">
        <button type="submit" aria-label="Favorite {{ $house->title }}"
            aria-pressed="{{ $isSaved ? 'true':'false' }}"
            title="{{ $isSaved ? 'Remove from favorites':'Save to favorites' }}"
            class="grid h-11 w-11 place-items-center rounded-full bg-white shadow-md transition hover:bg-rose-50 focus-visible:ring-4 focus-visible:ring-cyan-400">
            <svg width="24" height="24" viewBox="0 0 24 24" stroke="{{ $isSaved ? '#ed364f':'#072237' }}" fill="{{ $isSaved ? '#ff435b':'none' }}" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 21.1 3.6 13A5.8 5.8 0 0 1 12 5.1 5.8 5.8 0 0 1 20.4 13Z"/>
            </svg>
        </button>
    </form>
@elseif(!$viewer)
    <a href="{{ route('houses.resume',$house->id) }}" aria-label="Log in to save {{ $house->title }}"
       title="Log in to save" class="absolute right-3 top-3 z-10 grid h-11 w-11 place-items-center rounded-full bg-white shadow-md">
        <svg width="24" height="24" viewBox="0 0 24 24" stroke="#072237" fill="none" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true"><path d="M12 21.1 3.6 13A5.8 5.8 0 0 1 12 5.1 5.8 5.8 0 0 1 20.4 13Z"/></svg>
    </a>
@endif
