<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id', 'reminder_date', 'message', 'is_sent'
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}