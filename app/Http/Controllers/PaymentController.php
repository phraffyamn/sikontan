<?php

namespace App\Http\Controllers;

use App\Models\ConsultationSession;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function show(ConsultationSession $session)
    {
        if ($session->user_id !== auth()->id()) {
            abort(403);
        }
        if ($session->payment_status === 'paid') {
            return redirect()->route('konsultasi.room', $session);
        }
        return view('konsultasi.payment', compact('session'));
    }

    public function process(Request $request, ConsultationSession $session)
    {
        if ($session->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate(['payment_method' => 'required|in:transfer,cod']);

        // Simulate payment — in production, integrate Midtrans here
        $session->update([
            'payment_status' => 'paid',
            'payment_method' => $request->payment_method,
            'paid_at'        => now(),
            'status'         => 'waiting', // wait for consultant to accept
        ]);

        return redirect()->route('konsultasi.room', $session)
            ->with('success', 'Pembayaran berhasil! Menunggu konsultan bergabung...');
    }

    public function webhook(Request $request)
    {
        // Midtrans webhook handler placeholder
        return response()->json(['status' => 'ok']);
    }
}
