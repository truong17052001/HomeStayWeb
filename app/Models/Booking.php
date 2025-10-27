<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    //
    // Homestay.php
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // Booking.php
    public function homestay()
    {
        return $this->belongsTo(Homestay::class);
    }
}
