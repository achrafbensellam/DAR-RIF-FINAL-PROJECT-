@if($reservation->status==='cancelled' && !empty($reservation->admin_cancel_reason))
    <div class="my-4 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-950">
        <strong>Cancelled by DarRif · {{ substr((string)$reservation->admin_cancelled_at,0,10) }}</strong>
        <p class="mt-2 whitespace-pre-line break-words" dir="auto">{{ $reservation->admin_cancel_reason }}</p>
        @if($reservation->deposit_paid_at && $reservation->deposit>0)
            <p class="mt-2">Payment was recorded. Contact the host to check the refund status.</p>
        @endif
    </div>
@endif
