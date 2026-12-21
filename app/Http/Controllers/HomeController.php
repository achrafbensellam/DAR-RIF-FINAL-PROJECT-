<?php

namespace App\Http\Controllers;

use App\Models\House;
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

        return view('pages.home', compact('featuredHouses'));
    }
}
