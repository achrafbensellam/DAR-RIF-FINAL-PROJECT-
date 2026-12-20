<?php

namespace Database\Factories;

use App\Models\Neighborhood;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Neighborhood>
 */
class NeighborhoodFactory extends Factory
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
            'Mirador',
            'Quemado',
            'Sfiha',
            'Sabadia',
            'Calabonita',
            'Moroviejo',
        ]),
        'description' => fake()->paragraph(),
        'beach_distance_km' => fake()->randomFloat(1, 0.1, 5),
        'photo' => 'neighborhoods/default.jpg',
        ];
    }
}
