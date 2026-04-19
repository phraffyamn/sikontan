<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSubscribed
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check()) {
            return redirect()->route('subscribe')
                ->with('warning', 'Fitur ini hanya tersedia untuk member berlangganan.');
        }

        $user = auth()->user();
        if ($user->isAdmin() || $user->is_subscribed) {
            return $next($request);
        }

        return redirect()->route('subscribe')
            ->with('warning', 'Fitur ini hanya tersedia untuk member berlangganan.');
    }
}
