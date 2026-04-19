<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatSession;

class AdminChatController extends Controller
{
    public function index()
    {
        $sessions = ChatSession::withCount('messages')->orderByDesc('created_at')->paginate(15);
        return view('admin.chats.index', compact('sessions'));
    }

    public function show(ChatSession $chatSession)
    {
        $messages = $chatSession->messages()->orderBy('created_at')->get();
        return view('admin.chats.show', compact('chatSession', 'messages'));
    }

    public function destroy(ChatSession $chatSession)
    {
        $chatSession->delete();
        return redirect()->route('admin.chats.index')->with('success', 'Sesi chat berhasil dihapus!');
    }
}
