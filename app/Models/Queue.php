<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Queue extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id', 'queue_number', 'service_date', 'status'
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}