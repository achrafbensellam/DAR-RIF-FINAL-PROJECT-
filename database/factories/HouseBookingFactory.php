<?php

namespace Database\Factories;

use App\Models\HouseBooking;
use App\Models\House;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HouseBooking>
 */
class HouseBookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
       
             $house = House::inRandomOrder()->first();

        $client = User::where('role', 'client')
            ->inRandomOrder()->first();

        $nights = fake()->numberBetween(
            $house->min_nights,
            $house->min_nights + 5
        );

        $startDate = now()->subDays(30);

        $endDate = $startDate->copy()->addDays($nights);

        $subtotal = $house->price_per_night * $nights;

        $cleaningFee = $house->cleaning_fee;

        $discount = 0;

        $total = $subtotal + $cleaningFee - $discount;

        $deposit = round($total * 0.30, 2);

        return [
            'house_id' => $house->id,
            'user_id' => $client->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'guests' => fake()->numberBetween(1, $house->max_guests),
            'nights' => $nights,
            'subtotal' => $subtotal,
            'cleaning_fee' => $cleaningFee,
            'discount' => $discount,
            'total' => $total,
            'deposit' => $deposit,
            'deposit_paid_at' => $startDate->copy()->subDays(5),
            'message' => fake()->sentence(),
            'status' => 'completed',
        ];
      
    }
}
