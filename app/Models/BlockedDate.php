<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Override;

class BlockedDate extends Model
{
    use HasFactory;
    protected $fillable = [
        'house_id',
        'start_date',
        'end_date',
        'reason',
    ];
    #[Override]
    protected function casts():array{
        return [
            'start_date'=>'date',
            'end_date'=>'date',
        ];
    }
    public function house(){
        return $this->belongsTo(House::class);
    }
}
