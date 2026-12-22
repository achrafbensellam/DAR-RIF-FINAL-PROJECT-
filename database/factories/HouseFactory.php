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
    public function definition(): array
    {
        $price = fake()->numberBetween(250, 1000);

        $titles = [
            // Villas
            'Villa Azur' => 'villa',
            'Villa Yasmina' => 'villa',
            'Villa Saphir' => 'villa',
            'Villa Noor' => 'villa',
            'Villa Andalusia' => 'villa',
            'Villa Coral' => 'villa',
            'Villa Malak' => 'villa',
            'Villa Lina' => 'villa',
            'Villa Jawhara' => 'villa',
            'Villa Bahia' => 'villa',

            // Apartments
            'Quemado Bay Residence' => 'apartment',
            'Marina Pearl' => 'apartment',
            'Blue Coast Apartment' => 'apartment',
            'Al Hoceima Heights' => 'apartment',
            'Mediterranean Breeze' => 'apartment',
            'Sfiha Beach Residence' => 'apartment',
            'Rif Panorama' => 'apartment',
            'Casa Marina' => 'apartment',
            'Rif Horizon' => 'apartment',
            'Casa Mediterranea' => 'apartment',

            // Houses
            'Dar Al Bahr' => 'house',
            'Dar Al Amal' => 'house',
            'Casa Blanca del Rif' => 'house',
            'Dar Al Hana' => 'house',
            'Rif Mountain Retreat' => 'house',
            'Dar Zaytouna' => 'house',
            'Casa del Sol' => 'house',
            'Dar Al Qamar' => 'house',
            'Dar Al Warda' => 'house',
            'Petit Paradis du Rif' => 'house',
        ];

        $title = fake()->unique()->randomElement(array_keys($titles));

        return [
            'user_id' => User::where('role', 'owner')
                ->inRandomOrder()->firstOrFail()->id,

            'neighborhood_id' => Neighborhood::inRandomOrder()
                ->firstOrFail()->id,

            'title' => $title,

            'type' => $titles[$title],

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