<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Booking;
use App\Models\Review;

#[Fillable([
    'name',
    'email',
    'password',
    'phone',
    'address',
    'car_name',
    'seating_capacity'
])]

#[Hidden(['password', 'remember_token'])]

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // One user can have multiple bookings
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // One user can have one overall review
    public function review()
    {
        return $this->hasOne(Review::class);
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }
}
