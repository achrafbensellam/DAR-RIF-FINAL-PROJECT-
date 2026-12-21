<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Neighborhood extends Model
{
   use HasFactory;
   
   protected $fillable =[
    'name',
    'description',
    'beach_distance_km',
    'photo',
   ];
   public function houses(){
      return $this->hasMany(House::class); 
   }
}
