<?php

namespace Database\Factories;

use App\Models\HousePhoto;
use App\Models\House;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HousePhoto>
 */
class HousePhotoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'house_id' => House::inRandomOrder()->first()->id,
            'path' => fake()->randomElement([
            'houses/house1.jpg',
            'houses/house2.jpg',
            'houses/house3.jpg',
            'houses/house4.jpg',
            'houses/house5.jpg',
            'houses/house6.jpg',
            'houses/house7.jpg',
            'houses/house8.jpg',
        ]),

        'position' => 1,
        ];
    }
}
