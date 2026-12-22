<?php

namespace App\Models;

use DateTimeImmutable;
use DateTimeZone;
use DomainException;

// Value object, no database table. All calculations use integer centimes.
final class StayPrice
{
    public static function calculate(House $house, string $start, string $end): array
    {
        $utc = new DateTimeZone('UTC');
        $a = new DateTimeImmutable($start, $utc);
        $b = new DateTimeImmutable($end, $utc);
        $nights = (int) $a->diff($b)->format('%r%a');
        $min = max(1, (int) $house->min_nights);
        if ($nights < $min) {
            throw new DomainException("Minimum stay is $min night(s).");
        }
        $cents = static fn ($v) => (int) round((float) $v * 100);
        $mad = static fn ($v) => number_format($v / 100, 2, '.', '');
        $rate = $cents($house->price_per_night);
        $high = $cents($house->summer_price_per_night ?? $house->price_per_night);
        $fee = $cents($house->cleaning_fee);
        $monthly = $nights >= 28 && $house->monthly_price !== null;
        $lines = [];
        if ($monthly) {
            $month = $cents($house->monthly_price);
            $subtotal = intdiv($month * $nights + 15, 30);
            $lines[] = [$mad($month)." MAD × $nights / 30", $mad($subtotal)];
        } else {
            $summerBefore = static function ($day) {
                $year = (int) $day->format('Y');
                $days = (int) $day->setDate($year,7,1)->diff($day)->format('%r%a');
                return 62 * $year + min(62, max(0, $days));
            };
            $summer = $high === $rate ? 0 : $summerBefore($b) - $summerBefore($a);
            $subtotal = $rate * ($nights - $summer) + $high * $summer;
            foreach ([[$nights - $summer, $rate], [$summer, $high]] as [$qty,$price]) {
                if ($qty) {
                    $lines[] = [$mad($price)." MAD × $qty ".($qty === 1 ? 'night' : 'nights'), $mad($price * $qty)];
                }
            }
        }
        $discount = !$monthly && $nights >= 7 ? intdiv($subtotal + 5, 10) : 0;
        if ($discount) {
            $lines[] = ['Weekly discount (10%)', '-'.$mad($discount)];
        }
        $lines[] = ['Cleaning fee', $mad($fee)];
        $total = $subtotal - $discount + $fee;
        if ($total <= 0 || max($total, $subtotal) > 9999999999) {
            throw new DomainException('This stay is outside the supported price range.');
        }
        $amounts = [
            'nights' => $nights, 'subtotal' => $mad($subtotal),
            'cleaning_fee' => $mad($fee), 'discount' => $mad($discount),
            'total' => $mad($total), 'deposit' => $mad(intdiv($total * 3 + 5, 10)),
        ];
        return compact('lines', 'amounts');
    }
}
