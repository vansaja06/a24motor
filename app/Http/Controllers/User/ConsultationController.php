<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\ConsultationMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConsultationController extends Controller
{
    // Daftar konsultasi user
    public function index()
    {
        $consultations = Auth::user()->consultations()->latest()->get();
        return view('user.consultations.index', compact('consultations'));
    }

    // Form buat konsultasi baru
    public function create()
    {
        return view('user.consultations.create');
    }

    // Simpan konsultasi baru
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:200',
            'message' => 'required|string|min:10',
        ]);

        $consultation = Consultation::create([
            'user_id' => Auth::id(),
            'subject' => $request->subject,
            'status' => 'open',
        ]);

        ConsultationMessage::create([
            'consultation_id' => $consultation->id,
            'sender_id' => Auth::id(),
            'message' => $request->message,
        ]);

        return redirect()->route('consultations.show', $consultation)
            ->with('success', 'Konsultasi berhasil dibuat!');
    }

    // Detail konsultasi
    public function show(Consultation $consultation)
    {
        if ($consultation->user_id !== Auth::id()) {
            abort(403);
        }

        $messages = $consultation->messages()->with('sender')->get();
        return view('user.consultations.show', compact('consultation', 'messages'));
    }

    // Kirim pesan
    public function sendMessage(Request $request, Consultation $consultation)
    {
        if ($consultation->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'message' => 'required|string|min:1',
        ]);

        ConsultationMessage::create([
            'consultation_id' => $consultation->id,
            'sender_id' => Auth::id(),
            'message' => $request->message,
        ]);

        return redirect()->back()->with('success', 'Pesan terkirim!');
    }
}