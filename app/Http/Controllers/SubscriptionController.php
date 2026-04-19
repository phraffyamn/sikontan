<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionRequest;
use App\Models\User;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(['notes' => 'nullable|string|max:1000']);

        $existing = SubscriptionRequest::where('user_id', auth()->id())
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existing) {
            return back()->with('info', 'Permintaan berlangganan Anda sudah tercatat. Silakan tunggu konfirmasi admin.');
        }

        SubscriptionRequest::create([
            'user_id' => auth()->id(),
            'notes'   => $request->notes,
            'status'  => 'pending',
        ]);

        return back()->with('success', 'Permintaan berlangganan berhasil dikirim! Admin akan menghubungi Anda dalam 1x24 jam.');
    }

    public function index()
    {
        $requests = SubscriptionRequest::with('user')
            ->latest()
            ->paginate(20);
        return view('admin.subscriptions.index', compact('requests'));
    }

    public function approve(User $user)
    {
        $user->update(['is_subscribed' => true]);

        SubscriptionRequest::where('user_id', $user->id)
            ->where('status', 'pending')
            ->update([
                'status'      => 'approved',
                'approved_at' => now(),
                'approved_by' => auth()->id(),
            ]);

        return back()->with('success', "Akun {$user->name} berhasil diaktifkan sebagai subscriber.");
    }

    public function reject(User $user)
    {
        SubscriptionRequest::where('user_id', $user->id)
            ->where('status', 'pending')
            ->update(['status' => 'rejected']);

        return back()->with('success', "Permintaan berlangganan {$user->name} ditolak.");
    }

    public function revoke(User $user)
    {
        $user->update(['is_subscribed' => false]);
        return back()->with('success', "Akses subscriber {$user->name} telah dicabut.");
    }
}
