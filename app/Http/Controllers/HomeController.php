<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\PpatList;
use App\Models\Consultation;
use App\Models\ChatSession;

class HomeController extends Controller
{
    public function index()
    {
        $latestArticles = Article::published()->orderByDesc('published_at')->limit(6)->get();
        return view('home', compact('latestArticles'));
    }
}
