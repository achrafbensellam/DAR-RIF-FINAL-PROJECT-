<?php

namespace Database\Factories;

use App\Models\BlockedDate;
use App\Models\House;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BlockedDate>
 */
class BlockedDateFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
         $startDate = now()->addDays(
            fake()->numberBetween(1, 90)
        );

        $endDate = $startDate->copy()->addDays(
            fake()->numberBetween(2, 7)
        );

        return [
            'house_id' => House::inRandomOrder()->first()->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'reason' => fake()->randomElement([
                'Maintenance',
                'Owner personal use',
                'Renovation',
                'Cleaning',
                'External booking',
            ]),
        ];
    }
}
