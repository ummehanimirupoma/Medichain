<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FlightBooking extends Model
{
    protected $guarded = ['id'];
    
    protected $fillable = [
        'user_id',
        'flight_id',
        'booking_reference',
        'seat_number',
        'medical_condition',
        'special_requirements',
        'status',
        'total_amount'
    ];

    public function flight()
    {
        return $this->belongsTo(Flight::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}