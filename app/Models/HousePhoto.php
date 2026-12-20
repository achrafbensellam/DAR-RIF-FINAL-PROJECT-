<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HousePhoto extends Model
{
    use HasFactory;
    protected $fillable = [
        'house_id',
        'path',
        'position',
    ];
    public function house() {
        return $this->belongsTo(House::class);
    }
}
