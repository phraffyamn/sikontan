<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConsultationSession;
use App\Models\Consultant;
use App\Models\User;
use Illuminate\Http\Request;

class AdminKonsultasiController extends Controller
{
    public function index()
    {
        $sessions = ConsultationSession::with(['user', 'consultant.user', 'package'])
            ->latest()->paginate(20);
        $stats = [
            'waiting'   => ConsultationSession::where('status', 'waiting')->count(),
            'active'    => ConsultationSession::where('status', 'active')->count(),
            'completed' => ConsultationSession::where('status', 'completed')->count(),
            'revenue'   => ConsultationSession::where('payment_status', 'paid')->sum('price_paid'),
        ];
        return view('admin.konsultasi.index', compact('sessions', 'stats'));
    }

    public function show(ConsultationSession $session)
    {
        $session->load(['user', 'consultant.user', 'package', 'messages.user']);
        return view('admin.konsultasi.show', compact('session'));
    }

    public function consultants()
    {
        $consultants = User::where('is_consultant', true)->with('consultant')->paginate(20);
        $nonConsultants = User::where('is_consultant', false)->where('role', '!=', 'admin')->paginate(20);
        return view('admin.konsultasi.consultants', compact('consultants', 'nonConsultants'));
    }

    public function toggleConsultant(User $user)
    {
        if ($user->is_consultant) {
            $user->update(['is_consultant' => false]);
            $user->consultant?->delete();
        } else {
            $user->update(['is_consultant' => true]);
            Consultant::firstOrCreate(['user_id' => $user->id], [
                'specialization' => 'Pertanahan Umum',
                'is_available'   => true,
            ]);
        }
        return back()->with('success', 'Status konsultan diperbarui.');
    }
}
