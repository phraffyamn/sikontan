<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ConsultationController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:20',
        ], [
            'name.required' => 'Nama harus diisi.',
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'subject.required' => 'Subjek harus diisi.',
            'message.required' => 'Pesan harus diisi.',
            'message.min' => 'Pesan minimal 20 karakter.',
        ]);

        $consultation = Consultation::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'subject' => $request->subject,
            'message' => $request->message,
            'status' => 'pending',
        ]);

        try {
            \Log::info('New consultation received', [
                'id' => $consultation->id,
                'name' => $consultation->name,
                'subject' => $consultation->subject,
            ]);
        } catch (\Exception $e) {
        }

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Konsultasi berhasil dikirim!']);
        }

        return redirect()->back()->with('success', 'Terima kasih! Pesan konsultasi Anda telah berhasil dikirim. Tim kami akan segera menghubungi Anda.');
    }
}
