<?php

namespace Database\Factories;

use App\Models\Amenity;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Amenity>
 */
class AmenityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
              'name' => fake()->unique()->randomElement([
            'WiFi',
            'Parking',
            'Air Conditioning',
            'Kitchen',
            'Television',
            'Washing Machine',
            'Balcony',
            'Sea View',
            'Swimming Pool',
            'Elevator',
            'Hot Water',
            'Refrigerator',
        ]),
        ];
    }
}
