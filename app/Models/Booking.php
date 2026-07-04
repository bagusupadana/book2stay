<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'bookings';

    protected $fillable = [
        'booking_code',
        'guest_name',
        'phone',
        'check_in',
        'check_out',
        'guests',
        'villa_type',
    ];

    protected $casts = [
        'check_in'  => 'date',
        'check_out' => 'date',
        'guests'    => 'integer',
    ];
}