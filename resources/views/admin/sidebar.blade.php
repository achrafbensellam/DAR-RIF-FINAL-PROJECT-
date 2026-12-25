<aside class="da-side">
    <div class="flex items-center justify-between">
        <a class="da-brand" href="{{ $url('overview') }}">
            <img src="{{ asset('images/logo.png') }}" alt="" class="h-11 w-11 rounded-full bg-white object-contain">
            <span>Dar<span class="text-[#25CDF7]">Rif</span></span>
        </a>
        <button data-close-menu type="button" aria-label="Close navigation" class="da-mobile da-square text-2xl">×</button>
    </div>
    <nav aria-label="Administration">
        @foreach($sections as $key=>$label)
            <a href="{{ $url($key) }}" @if($section===$key) aria-current="page" @endif>
                <svg aria-hidden="true"><use href="#da-{{ $key }}"/></svg>{{ $label }}
                @if(!empty($waiting[$key]))<span class="da-count ml-auto">{{ $waiting[$key] }}</span>@endif
            </a>
        @endforeach
    </nav>
    <div class="da-bottom">
        <a href="{{ route('home') }}"><svg aria-hidden="true"><use href="#da-external"/></svg>View website</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"><svg aria-hidden="true"><use href="#da-out"/></svg>Log out</button>
        </form>
    </div>
</aside>
