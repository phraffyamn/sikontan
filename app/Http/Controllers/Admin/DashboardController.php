<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\Article;
use App\Models\ChatSession;
use App\Models\PpatList;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'consultations' => Consultation::count(),
            'pending_consultations' => Consultation::where('status', 'pending')->count(),
            'articles' => Article::count(),
            'chat_sessions' => ChatSession::count(),
            'ppat_list' => PpatList::count(),
        ];

        $recentConsultations = Consultation::orderByDesc('created_at')->limit(5)->get();
        $recentArticles = Article::orderByDesc('created_at')->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recentConsultations', 'recentArticles'));
    }
}
