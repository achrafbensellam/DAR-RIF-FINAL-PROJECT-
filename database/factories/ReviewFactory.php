<?php

namespace Database\Factories;

use App\Models\Review;
use App\Models\HouseBooking;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $booking = HouseBooking::where('status', 'completed')
            ->inRandomOrder()->first();

        return [
            'user_id' => $booking->user_id,
            'house_booking_id' => $booking->id,
            'rating' => fake()->numberBetween(1, 5),
            'comment' => fake()->randomElement([
                'Beautiful house and great location.',
                'Very clean and comfortable apartment.',
                'Amazing sea view.',
                'Good experience with the owner.',
                'Nice house but needs some improvements.',
            ]),
            'reply' => null,
        ];
    }
}
