<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class QueueController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->input('date', now()->toDateString());

        $bookings = Booking::with(['user', 'service', 'vehicle', 'queue'])
            ->where('service_date', $date)
            ->whereIn('status', ['confirmed', 'in_progress'])
            ->orderBy('queue_number')
            ->get();

        return view('admin.queues.index', compact('bookings', 'date'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:waiting,called,served,skipped',
        ]);

        $queue = $booking->queue()->firstOrCreate([], [
            'queue_number' => $booking->queue_number ?? 1,
            'service_date' => $booking->service_date,
        ]);

        $queue->update(['status' => $request->status]);

        $statusMap = [
            'waiting' => 'confirmed',
            'called' => 'in_progress',
            'served' => 'completed',
            'skipped' => 'confirmed',
        ];

        $booking->update(['status' => $statusMap[$request->status] ?? $booking->status]);

        return redirect()->back()->with('success', 'Status antrean berhasil diperbarui.');
    }
}
