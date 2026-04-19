<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use Illuminate\Http\Request;

class AdminConsultationController extends Controller
{
    public function index(Request $request)
    {
        $query = Consultation::orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $consultations = $query->paginate(15)->withQueryString();
        return view('admin.consultations.index', compact('consultations'));
    }

    public function show(Consultation $consultation)
    {
        return view('admin.consultations.show', compact('consultation'));
    }

    public function reply(Request $request, Consultation $consultation)
    {
        $request->validate([
            'admin_reply' => 'required|string|min:10',
        ], [
            'admin_reply.required' => 'Balasan harus diisi.',
            'admin_reply.min' => 'Balasan minimal 10 karakter.',
        ]);

        $consultation->update([
            'admin_reply' => $request->admin_reply,
            'status' => 'replied',
            'replied_at' => now(),
        ]);

        return redirect()->route('admin.consultations.show', $consultation)->with('success', 'Balasan berhasil dikirim!');
    }

    public function destroy(Consultation $consultation)
    {
        $consultation->delete();
        return redirect()->route('admin.consultations.index')->with('success', 'Konsultasi berhasil dihapus!');
    }
}
