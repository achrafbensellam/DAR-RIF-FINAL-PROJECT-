<?php

use App\Services\BookingClock;
use Illuminate\Support\Facades\Schedule;

Schedule::call(fn() => BookingClock::sync())
    ->name('darrif-booking-clock')
    ->everyMinute()
    ->withoutOverlapping(5);
