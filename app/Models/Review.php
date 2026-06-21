<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id', 'traveller_id', 'driver_id', 'rating', 'comment',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function traveller()
    {
        return $this->belongsTo(User::class, 'traveller_id');
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
}
