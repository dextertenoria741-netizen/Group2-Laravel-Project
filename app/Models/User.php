<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'shop_name',
        'location',
        'latitude',
        'longitude',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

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
        ];
    }

    public function isShop(): bool
    {
        return $this->role === 'shop';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    /**
     * Veterinarians (workers) this shop account owns.
     * Only meaningful when role === 'shop'.
     */
    public function veterinarians()
    {
        return $this->hasMany(Veterinarian::class);
    }

    /**
     * Bookings this customer has made.
     * Only meaningful when role === 'customer'.
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
