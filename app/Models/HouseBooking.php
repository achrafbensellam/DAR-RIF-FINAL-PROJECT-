<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Override;

class HouseBooking extends Model
{
    protected $fillable = [
        'house_id',
        'user_id',
        'start_date',
        'end_date',
        'guests',
        'nights',
        'subtotal',
        'cleaning_fee',
        'discount',
        'total',
        'deposit',
        'message',
    ];
    #[Override]
    protected function casts():array{
        return[
            'start_date'=>'date',
            'end_date'=>'date',
            'deposit_paid_at'=>'datetime',
        ];
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function house(){
        return $this->belongsTo(House::class);
    }
    public function review(){
        return $this->hasOne(Review::class);
    }
}
