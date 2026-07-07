<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    // 'fillable' is a security list. Only these columns can be changed by a user.
    protected $fillable = [
        'user_id', 
        'service_type', 
        'booking_time', 
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
