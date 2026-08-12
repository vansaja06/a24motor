<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\ConsultationMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConsultationController extends Controller
{
    // Daftar konsultasi
    public function index()
    {
        $consultations = Consultation::with(['user'])->latest()->paginate(15);
        return view('admin.consultations.index', compact('consultations'));
    }

    // Detail konsultasi
    public function show(Consultation $consultation)
    {
        $messages = $consultation->messages()->with('sender')->get();
        return view('admin.consultations.show', compact('consultation', 'messages'));
    }

    // Balas konsultasi
    public function reply(Request $request, Consultation $consultation)
    {
        $request->validate([
            'message' => 'required|string|min:1',
        ]);

        ConsultationMessage::create([
            'consultation_id' => $consultation->id,
            'sender_id' => Auth::id(),
            'message' => $request->message,
        ]);

        // Update status
        $consultation->update(['status' => 'waiting']);

        return redirect()->back()->with('success', 'Balasan terkirim!');
    }

    // Tutup konsultasi
    public function close(Consultation $consultation)
    {
        $consultation->update(['status' => 'closed']);
        return redirect()->back()->with('success', 'Konsultasi ditutup.');
    }
}