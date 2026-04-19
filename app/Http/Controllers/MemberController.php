<?php

namespace App\Http\Controllers;

use App\Models\ChatSession;

class MemberController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $sessionCount = ChatSession::where('user_id', $user->id)->count();
        return view('member.dashboard', compact('user', 'sessionCount'));
    }

    public function documents()
    {
        return view('member.documents');
    }

    public function history()
    {
        $sessions = ChatSession::where('user_id', auth()->id())
            ->withCount('messages')
            ->latest()
            ->paginate(10);
        return view('member.history', compact('sessions'));
    }
}
