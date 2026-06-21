<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Car extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'model', 'brand', 'car_number', 'car_type', 'seats',
        'price_per_km', 'price_per_day', 'color', 'fuel_type',
        'transmission', 'description', 'images', 'image', 'status',
        'driver_id', 'latitude', 'longitude', 'current_location',
    ];

    protected $casts = [
        'images' => 'array',
        'price_per_km' => 'decimal:2',
        'price_per_day' => 'decimal:2',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];

    public function driver()
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function getMainImageAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        if ($this->images && count($this->images) > 0) {
            return asset('storage/' . $this->images[0]);
        }
        return asset('assets/images/car-placeholder.png');
    }

    public function isAvailable()
    {
        return $this->status === 'available';
    }
}
