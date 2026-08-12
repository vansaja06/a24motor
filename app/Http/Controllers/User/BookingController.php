<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{
    // Halaman form booking
    public function create()
    {
        $vehicles = Auth::user()->vehicles;
        $services = Service::where('is_active', true)->get();

        return view('user.bookings.create', compact('vehicles', 'services'));
    }

    // Simpan booking
    public function store(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'service_id' => 'required|exists:services,id',
            'service_date' => 'required|date|after:today',
            'service_time' => 'required',
            'keluhan' => 'required|string|min:10',
            'foto_keluhan' => 'nullable|image|max:2048',
        ]);

        $service = Service::find($request->service_id);

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'vehicle_id' => $request->vehicle_id,
            'service_id' => $request->service_id,
            'booking_date' => now(),
            'service_date' => $request->service_date,
            'service_time' => $request->service_time,
            'keluhan' => $request->keluhan,
            'estimated_cost' => $service->price,
            'status' => 'pending',
        ]);

        // Upload foto keluhan
        if ($request->hasFile('foto_keluhan')) {
            $path = $request->file('foto_keluhan')->store('bookings', 'public');
            $booking->update(['foto_keluhan' => $path]);
        }

        return redirect()->route('booking.history')
            ->with('success', 'Booking berhasil! Menunggu konfirmasi admin.');
    }

    // Riwayat booking
    public function history()
    {
        $bookings = Auth::user()->bookings()
            ->with(['service', 'vehicle'])
            ->latest()
            ->paginate(10);

        return view('user.bookings.history', compact('bookings'));
    }

    // Detail progress booking
    public function progress(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        $progress = $booking->progress()->latest()->get();

        return view('user.bookings.progress', compact('booking', 'progress'));
    }
}