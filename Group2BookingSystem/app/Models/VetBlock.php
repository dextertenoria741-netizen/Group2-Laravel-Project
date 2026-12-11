<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VetBlock extends Model
{
    protected $fillable = [
        'veterinarian_id',
        'block_date',
        'start_time',
        'end_time',
        'reason',
    ];

    public function veterinarian()
    {
        return $this->belongsTo(Veterinarian::class);
    }
}
