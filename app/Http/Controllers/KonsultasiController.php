<?php

namespace App\Http\Controllers;

use App\Models\ConsultationPackage;
use App\Models\ConsultationSession;
use App\Models\ConsultationMessage;
use App\Models\Consultant;
use Illuminate\Http\Request;

class KonsultasiController extends Controller
{
    public function index()
    {
        $packages = ConsultationPackage::where('is_active', true)->orderBy('sort_order')->get();
        $availableConsultants = Consultant::where('is_available', true)->with('user')->count();
        return view('konsultasi.index', compact('packages', 'availableConsultants'));
    }

    public function packages()
    {
        $packages = ConsultationPackage::where('is_active', true)->orderBy('sort_order')->get();
        return view('konsultasi.packages', compact('packages'));
    }

    public function book(ConsultationPackage $package)
    {
        if (!$package->is_active) {
            return redirect()->route('konsultasi.index')->with('error', 'Paket tidak tersedia.');
        }
        return view('konsultasi.book', compact('package'));
    }

    public function bookStore(Request $request, ConsultationPackage $package)
    {
        $request->validate(['topic' => 'required|string|max:255']);

        $session = ConsultationSession::create([
            'user_id'          => auth()->id(),
            'package_id'       => $package->id,
            'topic'            => $request->topic,
            'status'           => 'waiting',
            'payment_status'   => 'unpaid',
            'duration_minutes' => $package->duration_minutes,
            'price_paid'       => $package->price,
        ]);

        return redirect()->route('konsultasi.payment', $session);
    }

    public function room(ConsultationSession $session)
    {
        if ($session->user_id !== auth()->id()) {
            abort(403);
        }
        if (!in_array($session->status, ['active', 'completed'])) {
            return redirect()->route('konsultasi.payment', $session)
                ->with('warning', 'Sesi belum aktif. Selesaikan pembayaran terlebih dahulu.');
        }

        $messages = $session->messages()->with('user')->get();
        return view('konsultasi.room', compact('session', 'messages'));
    }

    public function sendMessage(Request $request, ConsultationSession $session)
    {
        if ($session->user_id !== auth()->id()) {
            abort(403);
        }
        if ($session->status !== 'active') {
            return response()->json(['error' => 'Sesi tidak aktif'], 422);
        }

        $request->validate(['message' => 'required|string|max:2000']);

        $msg = ConsultationMessage::create([
            'session_id'  => $session->id,
            'user_id'     => auth()->id(),
            'message'     => $request->message,
            'sender_type' => 'user',
        ]);

        return response()->json(['message' => $msg->load('user'), 'success' => true]);
    }

    public function getMessages(ConsultationSession $session)
    {
        if ($session->user_id !== auth()->id()) {
            abort(403);
        }

        $after = request('after', 0);
        $messages = $session->messages()->with('user')->where('id', '>', $after)->get();

        // Auto-end if time expired
        if ($session->status === 'active' && $session->remaining_seconds <= 0) {
            $session->update(['status' => 'completed', 'ended_at' => now()]);
        }

        return response()->json([
            'messages'          => $messages,
            'status'            => $session->fresh()->status,
            'remaining_seconds' => $session->fresh()->remaining_seconds,
        ]);
    }

    public function endSession(ConsultationSession $session)
    {
        if ($session->user_id !== auth()->id()) {
            abort(403);
        }
        if ($session->status === 'active') {
            $session->update(['status' => 'completed', 'ended_at' => now()]);
        }
        return redirect()->route('konsultasi.rate', $session);
    }

    public function rateForm(ConsultationSession $session)
    {
        if ($session->user_id !== auth()->id()) {
            abort(403);
        }
        return view('konsultasi.rate', compact('session'));
    }

    public function rate(Request $request, ConsultationSession $session)
    {
        if ($session->user_id !== auth()->id() || $session->status !== 'completed') {
            abort(403);
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:500',
        ]);

        $session->update([
            'rating' => $request->rating,
            'review' => $request->review,
        ]);

        if ($session->consultant) {
            $consultant = $session->consultant;
            $avgRating = ConsultationSession::where('consultant_id', $consultant->id)
                ->whereNotNull('rating')->avg('rating');
            $totalSessions = ConsultationSession::where('consultant_id', $consultant->id)
                ->where('status', 'completed')->count();
            $consultant->update(['rating' => round($avgRating, 2), 'total_sessions' => $totalSessions]);
        }

        return redirect()->route('konsultasi.index')->with('success', 'Terima kasih atas penilaian Anda!');
    }
}
