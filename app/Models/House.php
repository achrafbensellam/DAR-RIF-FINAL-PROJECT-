<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Override;

class House extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'neighborhood_id',
        'title',
        'type',
        'description',
        'address',
        'rooms',
        'beds',
        'bathrooms',
        'max_guests',
        'price_per_night',
        'summer_price_per_night',
        'monthly_price',
        'cleaning_fee',
        'min_nights',
    ];
    #[Override]
    protected function casts(): array
    {
        return [
            'is_approved' => 'boolean',
            'is_published' => 'boolean',
            'price_per_night' => 'decimal:2',
            'summer_price_per_night' => 'decimal:2',
            'monthly_price' => 'decimal:2',
            'cleaning_fee' => 'decimal:2',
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
    public function photos()
    {
        return $this->hasMany(HousePhoto::class);
    }
    public function neighborHood()
    {
        return $this->belongsTo(Neighborhood::class,'neighborhood_id');
    }
    public function amenities()
    {
        return $this->belongsToMany(Amenity::class);
    }
}
