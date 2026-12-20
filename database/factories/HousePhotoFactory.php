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
            'path' => 'houses/default.jpg',
            'position' => 1,
        ];
    }
}
