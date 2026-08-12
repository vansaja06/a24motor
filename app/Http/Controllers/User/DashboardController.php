<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $data = [
            'total_bookings' => $user->bookings()->count(),
            'pending_bookings' => $user->bookings()->where('status', 'pending')->count(),
            'completed_bookings' => $user->bookings()->where('status', 'completed')->count(),
            'vehicles_count' => $user->vehicles()->count(),
            'recent_bookings' => $user->bookings()->with(['service', 'vehicle'])->latest()->take(5)->get(),
        ];

        return view('User.dashboard', $data);
    }
}