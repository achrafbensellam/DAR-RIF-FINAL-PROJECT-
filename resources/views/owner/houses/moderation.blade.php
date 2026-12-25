@if(isset($house) && !$house->is_published && $house->moderation_reason)
    <div class="my-4 rounded-xl bg-amber-50 p-4 text-sm text-amber-950">
        <strong>Admin feedback</strong>
        <p dir="auto" class="mt-2 whitespace-pre-line break-words">{{ $house->moderation_reason }}</p>
    </div>
@endif
