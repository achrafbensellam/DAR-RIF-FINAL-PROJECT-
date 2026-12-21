<?php

namespace App\Http\Controllers;

use App\Models\House;
use App\Models\Neighborhood;
use App\Models\Review;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredHouses = House::with([
            'photos',
            'neighborhood'
        ])
            ->where('is_published', true)
            ->where('is_approved', true)
            ->latest()
            ->limit(8)
            ->get();

        $neighborhoods = Neighborhood::withCount([
            'houses' => function ($query) {
                $query->where('is_published', true)
                    ->where('is_approved', true);
            }
        ])
            ->orderByDesc('houses_count')
            ->get();
        $reviews = Review::with('user:id,name,photo')
            ->whereBetween('rating', [1, 5])
            ->whereRaw("TRIM(comment) <> ''")
            ->latest()
            ->limit(9)
            ->get();

        return view('pages.home', compact(
            'featuredHouses',
            'neighborhoods',
            'reviews'
        ));
    }
}
