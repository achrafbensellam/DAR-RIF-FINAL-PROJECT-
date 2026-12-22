<?php

namespace Database\Seeders;

use App\Models\House;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateHouseTitlesSeeder extends Seeder
{
    public function run(): void
    {
        $titles = [
            'Villa Azur',
            'Dar Al Bahr',
            'Casa Mediterranea',
            'Rif Horizon',
            'Villa Yasmina',
            'Quemado Bay Residence',
            'Dar Al Amal',
            'Villa Saphir',
            'Marina Pearl',
            'Casa Blanca del Rif',
            'Villa Noor',
            'Dar Al Hana',
            'Blue Coast Apartment',
            'Villa Andalusia',
            'Rif Mountain Retreat',
            'Dar Zaytouna',
            'Villa Coral',
            'Al Hoceima Heights',
            'Casa del Sol',
            'Villa Malak',
            'Mediterranean Breeze',
            'Dar Al Qamar',
            'Villa Lina',
            'Sfiha Beach Residence',
            'Rif Panorama',
            'Dar Al Warda',
            'Villa Jawhara',
            'Casa Marina',
            'Villa Bahia',
            'Petit Paradis du Rif',
        ];

        DB::transaction(function () use ($titles) {

            $houses = House::orderBy('id')
                ->limit(count($titles))
                ->get();

            foreach ($houses as $index => $house) {
                $house->update([
                    'title' => $titles[$index],
                ]);
            }

        });
    }
}