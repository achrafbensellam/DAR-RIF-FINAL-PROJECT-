<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

final class BookingClock
{
    public static function sync(?int $ownerId = null): void
    {
        $rows = DB::table('house_bookings');
        if ($ownerId !== null) {
            $rows->whereIn('house_id', DB::table('houses')->select('id')->where('user_id', $ownerId));
        }
        $now = now();
        (clone $rows)->where('status', 'pending')
            ->where('created_at', '<=', $now->copy()->subHours(48))
            ->update(['status'=>'refused', 'updated_at'=>$now]);
        (clone $rows)->where('status', 'confirmed')
            ->where('end_date', '<', now('Africa/Casablanca')->toDateString())
            ->update(['status'=>'completed', 'updated_at'=>$now]);
    }
}
