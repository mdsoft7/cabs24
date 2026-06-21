<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'booking_number', 'traveller_id', 'car_id', 'driver_id',
        'pickup_location', 'pickup_lat', 'pickup_lng',
        'drop_location', 'drop_lat', 'drop_lng',
        'pickup_datetime', 'drop_datetime',
        'estimated_km', 'estimated_fare', 'final_fare', 'fare_type',
        'payment_method', 'payment_status', 'payment_id',
        'status', 'special_notes',
        'trip_started_at', 'trip_ended_at', 'actual_km',
        'cancellation_reason',
    ];

    protected $casts = [
        'pickup_datetime' => 'datetime',
        'drop_datetime' => 'datetime',
        'trip_started_at' => 'datetime',
        'trip_ended_at' => 'datetime',
        'estimated_km' => 'decimal:2',
        'estimated_fare' => 'decimal:2',
        'final_fare' => 'decimal:2',
        'actual_km' => 'decimal:2',
        'pickup_lat' => 'decimal:7',
        'pickup_lng' => 'decimal:7',
        'drop_lat' => 'decimal:7',
        'drop_lng' => 'decimal:7',
    ];

    public function traveller()
    {
        return $this->belongsTo(\App\Models\Traveller::class, 'traveller_id');
    }

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'pending'         => '<span class="badge bg-warning">Pending</span>',
            'confirmed'       => '<span class="badge bg-info">Confirmed</span>',
            'driver_assigned' => '<span class="badge bg-primary">Driver Assigned</span>',
            'started'         => '<span class="badge bg-success">In Progress</span>',
            'completed'       => '<span class="badge bg-success">Completed</span>',
            'cancelled'       => '<span class="badge bg-danger">Cancelled</span>',
            default           => '<span class="badge bg-secondary">' . ucfirst($this->status) . '</span>',
        };
    }

    public static function generateBookingNumber($phone = '0000000000')
    {
        $lastSix = substr($phone, -6);
        return 'C24' . $lastSix . rand(100, 999);
    }
}
