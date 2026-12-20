<?php

namespace Database\Factories;

use App\Models\House;
use App\Models\User;
use App\Models\Neighborhood;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<House>
 */
class HouseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
       $price = fake()->numberBetween(250, 1000);

    return [
        'user_id' => User::where('role', 'owner')
            ->inRandomOrder()->first()->id,

        'neighborhood_id' => Neighborhood::inRandomOrder()
            ->first()->id,

        'title' => fake()->randomElement([
            'Beautiful apartment near the beach',
            'Modern apartment with sea view',
            'Cozy house in Al Hoceima',
            'Luxury holiday villa',
            'Family apartment in Mirador',
        ]),

        'type' => fake()->randomElement([
            'apartment',
            'house',
            'villa',
        ]),

        'description' => fake()->paragraph(),
        'address' => fake()->streetAddress(),
        'rooms' => fake()->numberBetween(1, 4),
        'beds' => fake()->numberBetween(1, 6),
        'bathrooms' => fake()->numberBetween(1, 3),
        'max_guests' => fake()->numberBetween(2, 8),

        'price_per_night' => $price,
        'summer_price_per_night' => $price * 1.5,
        'monthly_price' => $price * 20,

        'cleaning_fee' => fake()->numberBetween(50, 150),
        'min_nights' => 2,
        'is_published' => true,
        'is_approved' => true,
    ];
    }
}
