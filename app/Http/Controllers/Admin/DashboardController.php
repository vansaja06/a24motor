<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Consultation;
use App\Models\Review;
use App\Models\Service;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $data = [
            'total_users' => User::count(),
            'total_bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'completed_bookings' => Booking::where('status', 'completed')->count(),
            'total_services' => Service::count(),
            'total_consultations' => Consultation::count(),
            'open_consultations' => Consultation::whereIn('status', ['open', 'waiting'])->count(),

            'total_revenue' => Booking::where('status', 'completed')->sum('actual_cost'),
            'monthly_revenue' => Booking::where('status', 'completed')
                ->whereYear('service_date', now()->year)
                ->whereMonth('service_date', now()->month)
                ->sum('actual_cost'),
            'avg_rating' => round((float) Review::avg('rating'), 1),

            'today_queue' => Booking::with(['user', 'service', 'vehicle'])
                ->where('service_date', $today)
                ->whereIn('status', ['confirmed', 'in_progress'])
                ->orderBy('queue_number')
                ->get(),

            'recent_bookings' => Booking::with(['user', 'service'])->latest()->take(8)->get(),
            'recent_consultations' => Consultation::with(['user'])->latest()->take(5)->get(),
            'recent_reviews' => Review::with(['user', 'booking.service'])->latest()->take(5)->get(),

            'booking_trend' => $this->monthlyTrend('bookings'),
            'revenue_trend' => $this->monthlyTrend('revenue'),
        ];

        return view('admin.dashboard', $data);
    }

    private function monthlyTrend(string $type): array
    {
        $labels = [];
        $data = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $labels[] = $date->format('M Y');

            $query = Booking::whereYear('service_date', $date->year)
                ->whereMonth('service_date', $date->month);

            $data[] = $type === 'revenue'
                ? (float) (clone $query)->where('status', 'completed')->sum('actual_cost')
                : $query->count();
        }

        return ['labels' => $labels, 'data' => $data];
    }
}
