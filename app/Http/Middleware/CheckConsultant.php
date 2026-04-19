<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckConsultant
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        if ($user && ($user->is_consultant || $user->isAdmin())) {
            return $next($request);
        }
        return redirect()->route('home')->with('error', 'Akses khusus konsultan.');
    }
}
