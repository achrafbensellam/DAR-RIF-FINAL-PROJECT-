<?php

namespace App\Http\Controllers;

use App\Models\Amenity;
use App\Models\House;
use App\Models\Neighborhood;
use DateTimeImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HouseController extends Controller
{
    public function index(Request $request)
    {
        $today = now('Africa/Casablanca')->addDay()->toDateString();
        $validator = Validator::make($request->query(), [
            'neighborhood' => ['nullable', 'string', 'max:255', 'exists:neighborhoods,name'],
            'guests' => ['nullable', 'integer', 'min:1'],
            'start_date' => ['nullable', 'required_with:end_date', 'date_format:Y-m-d', 'after_or_equal:'.$today],
            'end_date' => ['nullable', 'required_with:start_date', 'date_format:Y-m-d', 'after:start_date'],
            'min_price' => ['nullable', 'numeric', 'min:0', 'decimal:0,2'],
            'max_price' => ['nullable', 'numeric', 'min:0', 'decimal:0,2'],
            'amenities' => ['sometimes', 'array', 'list'],
            'amenities.*' => ['integer', 'distinct', 'exists:amenities,id'],
            'sort' => ['sometimes', 'string', 'in:newest,low,high'],
            'page' => ['sometimes', 'integer', 'min:1'],
        ]);

        if ($validator->fails()) {
            return redirect()->route('houses.index')->withErrors($validator);
        }

        $filters = $validator->validated();
        if (isset($filters['min_price'], $filters['max_price'])
            && $filters['min_price'] > $filters['max_price']) {
            unset($filters['max_price'], $filters['page']);
            return redirect()->route('houses.index', $filters)
                ->withErrors(['max_price' => 'Maximum price must be at least the minimum price.']);
        }

        $query = House::with(['photos', 'neighborhood', 'amenities'])
            ->where('is_published', true)->where('is_approved', true);

        if (isset($filters['neighborhood'])) {
            $query->whereHas('neighborhood', fn ($q) => $q->where('name', $filters['neighborhood']));
        }
        if (isset($filters['guests'])) {
            $query->where('max_guests', '>=', $filters['guests']);
        }

        // All selected amenities must be present.
        $ids = $filters['amenities'] ?? [];
        if ($ids) {
            $query->whereHas('amenities', fn ($q) => $q->whereIn('amenities.id', $ids), '=', count($ids));
        }

        $nights = 0;
        $rate = 'houses.price_per_night';
        $bindings = [];
        if (isset($filters['start_date'], $filters['end_date'])) {
            $start = $filters['start_date'];
            $end = $filters['end_date'];
            $from = new DateTimeImmutable($start);
            $until = new DateTimeImmutable($end);
            $nights = $from->diff($until)->days;

            // Half-open intervals [check-in, check-out) allow same-day turnover.
            $query->where('min_nights', '<=', $nights)
                ->whereDoesntHave('blockedDates', fn ($q) => $q
                    ->where('start_date', '<', $end)->where('end_date', '>', $start))
                ->whereDoesntHave('housebookings', fn ($q) => $q
                    ->where(fn ($busy) => $busy->where('status','confirmed')
                        ->orWhere(fn ($hold) => $hold->where('status','pending')->where('created_at','>', now()->subHours(48))))
                    ->where('start_date', '<', $end)->where('end_date', '>', $start));

            $summer = $this->summerNightsBefore($until) - $this->summerNightsBefore($from);
            // 1.0 prevents integer division in SQLite. Only bound values enter SQL.
            $rate = 'ROUND((houses.price_per_night * ? + COALESCE(houses.summer_price_per_night, houses.price_per_night) * ?) * 1.0 / ?, 2)';
            $bindings = [$nights - $summer, $summer, $nights];
        }

        $query->select('houses.*')->selectRaw($rate.' AS search_rate', $bindings);
        if (isset($filters['min_price'])) {
            $query->whereRaw($rate.' >= CAST(? AS DECIMAL(12,2))', [...$bindings, $filters['min_price']]);
        }
        if (isset($filters['max_price'])) {
            $query->whereRaw($rate.' <= CAST(? AS DECIMAL(12,2))', [...$bindings, $filters['max_price']]);
        }
        $sort = $filters['sort'] ?? 'newest';
        if ($sort === 'newest') {
            $query->latest();
        } else {
            $query->orderBy('search_rate', $sort === 'low' ? 'asc' : 'desc');
        }

        $houses = $query->orderByDesc('houses.id')->paginate(12)->withQueryString();
        $neighborhoods = Neighborhood::orderBy('name')->get(['id', 'name']);
        $amenities = Amenity::orderBy('name')->get(['id', 'name']);

        return view('pages.houses', compact('houses', 'neighborhoods', 'amenities', 'filters', 'nights', 'today'));
    }

    // Each full year has 62 July/August nights. Count only elapsed nights in this year.
    private function summerNightsBefore(DateTimeImmutable $day): int
    {
        $year = (int) $day->format('Y');
        $july = $day->setDate($year, 7, 1);
        $elapsed = (int) $july->diff($day)->format('%r%a');

        return $year * 62 + max(0, min(62, $elapsed));
    }
}
