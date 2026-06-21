<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Driver extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'phone', 'license_number', 'license_image',
        'aadhar_number', 'aadhar_image', 'profile_photo', 'address',
        'city', 'state', 'dob', 'status', 'latitude', 'longitude',
        'is_online', 'rating', 'total_trips', 'bio',
    ];

    protected $casts = [
        'dob' => 'date',
        'is_online' => 'boolean',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function car()
    {
        return $this->hasOne(Car::class, 'driver_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getNameAttribute()
    {
        return $this->user->name ?? 'Unknown';
    }

    public function getEmailAttribute()
    {
        return $this->user->email ?? '';
    }

    public function isApproved()
    {
        return $this->status === 'approved';
    }
}
