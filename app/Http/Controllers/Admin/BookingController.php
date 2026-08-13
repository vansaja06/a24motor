<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ServiceProgress;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    // Daftar semua booking
    public function index()
    {
        $bookings = Booking::with(['user', 'service', 'vehicle'])->latest()->paginate(15);
        return view('admin.bookings.index', compact('bookings'));
    }

    // Detail booking
    public function show(Booking $booking)
    {
        $progress = $booking->progress()->latest()->get();
        return view('admin.bookings.show', compact('booking', 'progress'));
    }

    // Konfirmasi booking
    public function confirm(Booking $booking)
    {
        $booking->update(['status' => 'confirmed']);

        // Generate nomor antrean
        $queueNumber = Booking::where('service_date', $booking->service_date)
            ->where('status', 'confirmed')
            ->count() + 1;

        $booking->update(['queue_number' => $queueNumber]);

        return redirect()->back()->with('success', 'Booking dikonfirmasi! Nomor antrean: ' . $queueNumber);
    }

    // Tolak booking
    public function reject(Booking $booking)
    {
        $booking->update(['status' => 'rejected']);
        return redirect()->back()->with('success', 'Booking ditolak.');
    }

    // Update progress
    public function updateProgress(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:pending,on_progress,checking,repairing,cleaning,done',
            'description' => 'nullable|string',
            'actual_cost' => 'nullable|numeric|min:0',
        ]);

        ServiceProgress::create([
            'booking_id' => $booking->id,
            'progress_date' => now(),
            'status' => $request->status,
            'description' => $request->description,
        ]);

        // Update status booking
        $statusMap = [
            'pending' => 'pending',
            'on_progress' => 'in_progress',
            'checking' => 'in_progress',
            'repairing' => 'in_progress',
            'cleaning' => 'in_progress',
            'done' => 'completed',
        ];

        $update = ['status' => $statusMap[$request->status] ?? 'in_progress'];

        // Saat servis selesai, catat biaya aktual -> pendapatan di admin panel auto terupdate
        if ($request->status === 'done') {
            $update['actual_cost'] = $request->filled('actual_cost')
                ? $request->actual_cost
                : $booking->service->price;
        }

        $booking->update($update);

        return redirect()->back()->with('success', 'Progress berhasil diupdate!');
    }
}