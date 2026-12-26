<?php

namespace App\Http\Controllers;

use App\Services\DatabaseUploads;
use App\Models\{Amenity, House, HouseBooking, HousePhoto, Neighborhood};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Gate, Storage};
use Illuminate\Validation\ValidationException;
use Throwable;
use RuntimeException;

class OwnerHouseController extends Controller
{
    private function photosDisk()
    {
        return config('filesystems.database_uploads') ? new DatabaseUploads : Storage::disk('public');
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $admin = $user->role === 'admin';
        if (!$admin && !$user->is_approved) {
            return to_route('owner.waiting');
        }

        $base = House::query()->when(!$admin, fn($q) => $q->where('user_id', $user->id));
        $counts = [
            'all' => (clone $base)->count(),
            'live' => (clone $base)->where('is_published', true)->where('is_approved', true)->count(),
            'pending' => (clone $base)->where('is_published', true)->where('is_approved', false)->count(),
            'draft' => (clone $base)->where('is_published', false)->count(),
        ];
        $filter = $request->query('status', 'all');
        abort_unless(is_string($filter) && isset($counts[$filter]), 422);
        match ($filter) {
            'live' => $base->where('is_published', true)->where('is_approved', true),
            'pending' => $base->where('is_published', true)->where('is_approved', false),
            'draft' => $base->where('is_published', false),
            default => null,
        };
        $houses = $base->with(['photos', 'neighborhood'])->latest('updated_at')
            ->orderByDesc('id')->paginate(9)->withQueryString();

        if (!$admin) {
            $owned = HouseBooking::whereHas('house', fn($q) => $q->where('user_id', $user->id));
            $pending = (clone $owned)->where('status', 'pending')
                ->where('created_at', '>', now()->subHours(48))
                ->with('house:id,title')->oldest()->orderByDesc('id')->get();

            $recent = (clone $owned)->whereIn('status', ['confirmed', 'refused'])
                ->latest('updated_at')->orderByDesc('id')->limit(2)->get();
            $requests = $pending->take(3)->concat($recent)->take(5);
            $requests->loadMissing(['house.photos', 'user:id,name']);

            return view('owner.dashboard', compact('houses', 'counts', 'filter', 'user', 'pending', 'requests'));
        }

        return view('owner.houses.index', compact('houses', 'counts', 'filter', 'admin', 'user'));
    }

    public function show(House $house)
    {
        Gate::authorize('manage-house', $house);
        $house->load(['photos', 'neighborhood', 'amenities']);
        return view('owner.houses.show', compact('house'));
    }

    public function create()
    {
        return $this->form(new House());
    }

    public function edit(House $house)
    {
        Gate::authorize('manage-house', $house);
        return $this->form($house->load(['photos', 'amenities']));
    }

    private function form(House $house)
    {
        return view('owner.houses.form', [
            'house' => $house,
            'areas' => Neighborhood::orderBy('name')->get(),
            'amenities' => Amenity::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $house = new House();
        $house->user_id = $request->user()->id;
        return $this->save($request, $house);
    }

    public function update(Request $request, House $house)
    {
        Gate::authorize('manage-house', $house);
        return $this->save($request, $house);
    }

    private function save(Request $request, House $house)
    {
        $money = ['numeric', 'decimal:0,2', 'max:999999.99'];
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'neighborhood_id' => ['required', 'integer', 'exists:neighborhoods,id'],
            'rooms' => ['required', 'integer', 'between:1,100'],
            'beds' => ['required', 'integer', 'between:1,100'],
            'bathrooms' => ['required', 'integer', 'between:1,100'],
            'max_guests' => ['required', 'integer', 'between:1,100'],
            'min_nights' => ['required', 'integer', 'between:1,365'],
            'price_per_night' => ['required', 'min:0.01', ...$money],
            'summer_price_per_night' => ['nullable', 'min:0.01', ...$money],
            'monthly_price' => ['nullable', 'numeric', 'decimal:0,2', 'between:0.01,99999999.99'],
            'cleaning_fee' => ['required', 'min:0', ...$money],
            'amenities' => ['sometimes', 'array', 'list'],
            'amenities.*' => ['integer', 'distinct', 'exists:amenities,id'],
            'photos' => ['sometimes', 'array', 'list', 'max:6'],
            'photos.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=5000,max_height=5000'],
            'is_published' => ['required', 'boolean'],
        ]);
        $ids = $data['amenities'] ?? [];
        $publish = $request->boolean('is_published');
        unset($data['amenities'], $data['photos'], $data['is_published']);
        $new = [];
        $old = [];
        $editing = $house->exists;
        try {
            foreach ($request->file('photos', []) as $file) {
                $path = $this->photosDisk()->putFile('darrif/houses/' . $house->user_id, $file);
                if (!$path) {
                    throw ValidationException::withMessages(['photos' => 'Upload failed. Try again.']);
                }
                $new[] = 'storage/' . $path;
            }
            DB::transaction(function () use (&$house, $editing, $data, $publish, $ids, $new, &$old) {
                if ($editing) {
                    $house = House::lockForUpdate()->findOrFail($house->id);
                    Gate::authorize('manage-house', $house);
                }
                $house->fill($data);
                $house->is_published = $publish;
                if ($publish) {
                    $house->moderation_reason = null;
                }
                if (!$editing || request()->user()->role !== 'admin') {
                    $house->is_approved = false;
                }
                $house->saveOrFail();
                $house->amenities()->sync($ids);
                if ($new) {
                    $old = $house->photos()->pluck('path')->all();
                    $house->photos()->delete();
                    foreach ($new as $i => $path) {
                        $photo = new HousePhoto();
                        $photo->path = $path;
                        $photo->position = $i + 1;
                        if (!$house->photos()->save($photo)) {
                            throw new RuntimeException('Photo save failed.');
                        }
                    }
                }
            });
        } catch (Throwable $e) {
            $this->cleanup($new, $house);
            throw $e;
        }
        $this->cleanup($old, $house);
       $sent = $house->is_published && !$house->is_approved;

$message = $sent
    ? 'Publication request sent!'
    : ($house->is_published
        ? 'Changes saved.'
        : 'Draft saved.');

return to_route('owner.houses.show', $house)
    ->with('success', $message)
    ->with('house_review_sent', $sent);
    }

    public function destroy(House $house)
    {
        Gate::authorize('manage-house', $house);
        $paths = DB::transaction(function () use ($house) {
            $house = House::lockForUpdate()->findOrFail($house->id);
            Gate::authorize('manage-house', $house);
            if (DB::table('house_bookings')->where('house_id', $house->id)->exists()) {
                return null;
            }
            $paths = $house->photos()->pluck('path')->all();
            $house->photos()->delete();
            $house->amenities()->detach();
            foreach (['house_user', 'blocked_dates'] as $table) {
                DB::table($table)->where('house_id', $house->id)->delete();
            }
            if (!$house->delete()) {
                throw new \RuntimeException('Could not delete home.');
            }
            return $paths;
        });
        if ($paths === null) {
            return back()->withErrors(['house' => 'This home has booking records. Save it as a draft instead.']);
        }
        $this->cleanup($paths, $house);
        return to_route('owner.houses.index')->with('success', 'Home deleted.');
    }

    private function cleanup(array $paths, House $house): void
    {
        foreach ($paths as $path) {
            if (is_string($path) && preg_match('~^storage/darrif/houses/' . $house->user_id . '/[a-zA-Z0-9]+\.(jpg|jpeg|png|webp)$~D', $path)) {
                $this->photosDisk()->delete(substr($path, 8));
            }
        }
    }
}
