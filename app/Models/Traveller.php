<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Traveller extends Authenticatable
{
    use HasFactory, SoftDeletes, Notifiable;

    protected $fillable = [
        'user_id', 'name', 'email', 'password', 'phone', 'profile_photo', 'address',
        'city', 'state', 'dob', 'status',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'dob'               => 'date',
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    /** Optional link to a users table account (for admins who also have a traveller profile) */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'traveller_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'traveller_id');
    }
}
