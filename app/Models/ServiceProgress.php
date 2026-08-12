<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceProgress extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id', 'progress_date', 'status', 'description'
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}