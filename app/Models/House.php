<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Override;

class House extends Model
{
    protected $fillable = [
        'user_id',
        'neighborhood_id',
        'title',
        'type',
        'description',
        'address',
        'rooms',
        'beds',
        'bethrooms',
        'max_guests',
        'price_per_night',
        'summer_price_per_night',
        'mothly_price',
        'cleaning_fee',
        'min_nights',
    ];
    #[Override]
    protected function casts(): array
    {
        return [
            'is_approved' => 'boolean',
        ];
    }
    public function user()
    {
        // hadi kat3ni inaho had house($this) 3ndha 3la9a m3a user (User::class)
        return $this->belongsTo(User::class);
    }
    public function favouritedBy()
    {
        return $this->belongsToMany(User::class);
    }
    public function housebookings()
    {
        return $this->hasMany(HouseBooking::class);
    }
    public function blockedDates()
    {
        return $this->hasMany(BlockedDate::class);
    }
    public function housePhoto()
    {
        return $this->hasMany(HousePhoto::class);
    }
    public function neighborHoods()
    {
        return $this->belongsTo(Neighborhood::class);
    }
    public function amenitys()
    {
        return $this->belongsToMany(Amenity::class);
    }
}
