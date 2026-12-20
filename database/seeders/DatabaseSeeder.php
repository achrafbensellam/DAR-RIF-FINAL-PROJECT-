<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Neighborhood;
use App\Models\Amenity;
use App\Models\House;
use App\Models\HousePhoto;
use App\Models\BlockedDate;
use App\Models\HouseBooking;
use App\Models\Review;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'achraf bensellam',
            'email' => 'admin@darrif.test',
            'role' => 'admin'
        ]);

        User::factory()->count(5)->create([
            // 'name' => 'Owner DarRif',
            // 'email' => 'owner@darrif.test',
            'role' => 'owner',
        ]);

        User::factory()->count(11)->create([
            // 'name' => 'Client DarRif',
            // 'email' => 'client@darrif.test',
            'role' => 'client',
        ]);

        //! neighborhood:
        Neighborhood::factory()->count(6)->create();
        //! Amenity:
        Amenity::factory()->count(12)->create();
        //! house:
        House::factory()->count(30)->create();
        //! housePhoto:
        foreach (House::all() as $house) {

            for ($i = 1; $i <= 3; $i++) {

                HousePhoto::factory()->create([
                    'house_id' => $house->id,
                    'position' => $i,
                ]);
            }
        }
        //! house_Amenity:
        foreach (House::all() as $house) {
            $amenities = Amenity::inRandomOrder()->limit(5)->pluck('id');
            $house->amenities()->attach($amenities);
        }
        //! Blocked Dates:
        BlockedDate::factory()->count(15)->create();
        //! House Bookings:

        foreach (House::inRandomOrder()->limit(20)->get() as $house) {

            HouseBooking::factory()->create([
                'house_id' => $house->id,
                'guests' => fake()->numberBetween(1, $house->max_guests),
                'nights' => 5,
                'start_date' => now()->subDays(30),
                'end_date' => now()->subDays(25),
                'subtotal' => $house->price_per_night * 5,
                'cleaning_fee' => $house->cleaning_fee,
                'total' => ($house->price_per_night * 5) + $house->cleaning_fee,
                'deposit' => round(
                    (($house->price_per_night * 5) + $house->cleaning_fee) * 0.30,
                    2
                ),
            ]);
        }
        //! Favourite Houses:

        $clients = User::where('role', 'client')->get();

        foreach ($clients as $client) {

            $houses = House::inRandomOrder()->limit(3)->pluck('id');

            $client->favouriteHouses()->attach($houses);
        }
        //! Reviews:

        $bookings = HouseBooking::where('status', 'completed')->inRandomOrder()->limit(15)->get();

        foreach ($bookings as $booking) {

            Review::factory()->create([
                'user_id' => $booking->user_id,
                'house_booking_id' => $booking->id,
            ]);
        }
    }
}
