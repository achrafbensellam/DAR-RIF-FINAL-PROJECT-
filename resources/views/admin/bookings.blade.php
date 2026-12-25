<div class="da-table">
    <table>
        <thead><tr><th>Home</th><th>Guest</th><th>Stay dates</th><th>Guests</th><th>Total</th><th>Status</th></tr></thead>
        <tbody>
            @forelse($bookings as $booking)
                @php
                    $from = new DateTimeImmutable($booking->start_date);
                    $to = new DateTimeImmutable($booking->end_date);
                    $range = $from->format($from->format('Y-m')===$to->format('Y-m')?'j':'j M Y').' – '.$to->format('j M Y');
                @endphp
                <tr>
                    <td data-label="Home"><div class="da-cell"><img data-fallback="{{ $cover(null) }}" src="{{ $cover($booking->cover) }}" alt="" class="da-thumb"><b>{{ $booking->title ?? 'Removed home' }}</b></div></td>
                    <td data-label="Guest"><div class="da-cell"><span class="da-face">{{ $initial($booking->name) }}@if($booking->photo)<img src="{{ $avatar($booking->photo) }}" alt="">@endif</span>{{ $booking->name ?? 'Unknown' }}</div></td>
                    <td data-label="Stay dates">{{ $range }}</td>
                    <td data-label="Guests">{{ $booking->guests }}</td>
                    <td data-label="Total">{{ $cash($booking->total) }}</td>
                    <td data-label="Status"><span class="da-status" data-state="{{ $booking->status }}">{{ $booking->status === 'refused' ? 'Declined' : ucfirst($booking->status) }}</span></td>
                </tr>
            @empty
                <tr><td colspan="6" class="da-empty">No bookings yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
