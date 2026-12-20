<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'password',
    'phone',
    'country',
    // 'role',
    'photo',
    'proof_document'
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_approved'=> 'boolean',
            'is_blocked' => 'boolean',
        ];
    }
    public function houses(){
        // hadi kat3ni anaho had user($this) ye9dar ikon 3endo many houses mn model (House)
        return $this->hasMany(House::class);
    }
    public function houseBookings(){
        return $this->hasMany(HouseBooking::class);
    }
    public function favouriteHouses(){
        return $this->belongsToMany(House::class);
    }
    public function reviews(){
        return $this->hasMany(Review::class); 
    }
}
