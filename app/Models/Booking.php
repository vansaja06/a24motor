<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'vehicle_id',
        'service_id',
        'booking_date',
        'service_date',
        'service_time',
        'keluhan',
        'foto_keluhan',
        'status',
        'estimated_cost',
        'actual_cost',
        'queue_number'
    ];

    protected $casts = [
        'booking_date' => 'date',
        'service_date' => 'date',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Vehicle
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    // Relasi ke Service
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    // Relasi ke Progress
    public function progress()
    {
        return $this->hasMany(ServiceProgress::class);
    }

    // Relasi ke Queue
    public function queue()
    {
        return $this->hasOne(Queue::class);
    }

    // Relasi ke Review
    public function review()
    {
        return $this->hasOne(Review::class);
    }
}