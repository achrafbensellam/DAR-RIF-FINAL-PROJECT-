<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

class Neighborhood extends Model
{
   protected $fillable =[
    'name',
    'description',
    'beach_distance_km',
    'photo',
   ];
   public function house(){
      return $this->hasMany(House::class); 
   }
}
