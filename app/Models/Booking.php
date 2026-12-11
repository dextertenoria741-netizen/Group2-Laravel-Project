<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'veterinarian_id',
        'original_veterinarian_id',
        'owner_name',
        'contact_number',
        'pet_name',
        'pet_type',
        'service',
        'booking_date',
        'booking_time',
        'status',
        'arrived',
        'reassigned_at',
        'reassign_reason',
    ];

    protected $casts = [
        'reassigned_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function veterinarian()
    {
        return $this->belongsTo(Veterinarian::class);
    }

    // The vet this booking was originally with, before an emergency move.
    public function originalVeterinarian()
    {
        return $this->belongsTo(Veterinarian::class, 'original_veterinarian_id');
    }

    public function wasReassigned(): bool
    {
        return $this->original_veterinarian_id !== null && $this->reassigned_at !== null;
    }

    // Emergency happened but no other vet could take it.
    public function needsReschedule(): bool
    {
        return $this->user_id !== null
            && $this->reassign_reason !== null
            && $this->reassigned_at === null;
    }
}