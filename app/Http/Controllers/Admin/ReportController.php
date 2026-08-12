<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;

class ReportController extends Controller
{
    public function index()
    {
        $year = now()->year;
        $month = now()->month;

        $totalRevenue = Booking::where('status', 'completed')->sum('actual_cost');
        $monthlyRevenue = Booking::where('status', 'completed')
            ->whereYear('service_date', $year)
            ->whereMonth('service_date', $month)
            ->sum('actual_cost');
        $yearlyRevenue = Booking::where('status', 'completed')
            ->whereYear('service_date', $year)
            ->sum('actual_cost');
        $avgRevenue = Booking::where('status', 'completed')->avg('actual_cost');

        // Tren pendapatan & jumlah booking 12 bulan terakhir
        $monthlyLabels = [];
        $monthlyRevenueData = [];
        $monthlyBookingData = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthlyLabels[] = $date->format('M Y');
            $monthlyRevenueData[] = (float) Booking::where('status', 'completed')
                ->whereYear('service_date', $date->year)
                ->whereMonth('service_date', $date->month)
                ->sum('actual_cost');
            $monthlyBookingData[] = Booking::whereYear('service_date', $date->year)
                ->whereMonth('service_date', $date->month)
                ->count();
        }

        $serviceStats = Service::withCount(['bookings' => function ($q) {
            $q->where('status', 'completed');
        }])->orderByDesc('bookings_count')->take(10)->get();

        $statusCounts = Booking::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.reports.index', compact(
            'totalRevenue',
            'monthlyRevenue',
            'yearlyRevenue',
            'avgRevenue',
            'monthlyLabels',
            'monthlyRevenueData',
            'monthlyBookingData',
            'serviceStats',
            'statusCounts',
            'year',
        ));
    }
}
