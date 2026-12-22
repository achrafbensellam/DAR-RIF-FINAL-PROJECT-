@if(session('success'))
    <p role="status" class="my-4 rounded-xl bg-emerald-50 p-4 text-emerald-900">{{ session('success') }}</p>
@endif
@error('house')
    <p role="alert" class="my-4 rounded-xl bg-red-50 p-4 text-red-800">{{ $message }}</p>
@enderror
