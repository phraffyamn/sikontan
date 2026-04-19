<?php

namespace App\Http\Controllers;

use App\Models\ConsultationSession;
use App\Models\ConsultationMessage;
use App\Models\Consultant;
use Illuminate\Http\Request;

class KonsultanController extends Controller
{
    public function dashboard()
    {
        $consultant = auth()->user()->consultant;
        if (!$consultant && auth()->user()->isAdmin()) {
            // Admin can view all sessions
            $waiting  = ConsultationSession::where('status', 'waiting')->where('payment_status', 'paid')->with(['user', 'package'])->latest()->get();
            $active   = ConsultationSession::where('status', 'active')->with(['user', 'package'])->latest()->get();
            $recent   = ConsultationSession::where('status', 'completed')->with(['user', 'package'])->latest()->limit(10)->get();
            return view('konsultan.dashboard', compact('waiting', 'active', 'recent', 'consultant'));
        }

        if (!$consultant) {
            abort(403);
        }

        $waiting = ConsultationSession::where('status', 'waiting')
            ->where('payment_status', 'paid')
            ->with(['user', 'package'])->latest()->get();

        $active = ConsultationSession::where('consultant_id', $consultant->id)
            ->where('status', 'active')
            ->with(['user', 'package'])->latest()->get();

        $recent = ConsultationSession::where('consultant_id', $consultant->id)
            ->where('status', 'completed')
            ->with(['user', 'package'])->latest()->limit(10)->get();

        return view('konsultan.dashboard', compact('waiting', 'active', 'recent', 'consultant'));
    }

    public function accept(ConsultationSession $session)
    {
        if ($session->status !== 'waiting' || $session->payment_status !== 'paid') {
            return back()->with('error', 'Sesi tidak dapat diterima.');
        }

        $consultant = auth()->user()->consultant;
        if (!$consultant && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $session->update([
            'consultant_id' => $consultant?->id,
            'status'        => 'active',
            'started_at'    => now(),
        ]);

        if ($consultant) {
            $consultant->update(['is_available' => false]);
        }

        return redirect()->route('konsultan.session.messages', $session)
            ->with('success', 'Sesi dimulai!');
    }

    public function end(ConsultationSession $session)
    {
        $consultant = auth()->user()->consultant;
        if ($consultant && $session->consultant_id !== $consultant->id && !auth()->user()->isAdmin()) {
            abort(403);
        }

        if ($session->status === 'active') {
            $session->update(['status' => 'completed', 'ended_at' => now()]);
            if ($consultant) {
                $consultant->update(['is_available' => true]);
            }
        }

        return back()->with('success', 'Sesi diakhiri.');
    }

    public function getMessages(ConsultationSession $session)
    {
        $consultant = auth()->user()->consultant;
        if ($consultant && $session->consultant_id !== $consultant->id && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $after    = request('after', 0);
        $messages = $session->messages()->with('user')->where('id', '>', $after)->get();

        if ($session->status === 'active' && $session->remaining_seconds <= 0) {
            $session->update(['status' => 'completed', 'ended_at' => now()]);
            if ($consultant) {
                $consultant->update(['is_available' => true]);
            }
        }

        return response()->json([
            'messages'          => $messages,
            'status'            => $session->fresh()->status,
            'remaining_seconds' => $session->fresh()->remaining_seconds,
        ]);
    }

    public function room(ConsultationSession $session)
    {
        $consultant = auth()->user()->consultant;
        if ($consultant && $session->consultant_id !== $consultant->id && !auth()->user()->isAdmin()) {
            abort(403);
        }
        $messages = $session->messages()->with('user')->get();
        return view('konsultan.room', compact('session', 'messages'));
    }

    public function sendMessage(Request $request, ConsultationSession $session)
    {
        $consultant = auth()->user()->consultant;
        if ($consultant && $session->consultant_id !== $consultant->id && !auth()->user()->isAdmin()) {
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
            'sender_type' => 'consultant',
        ]);

        return response()->json(['message' => $msg->load('user'), 'success' => true]);
    }
}
