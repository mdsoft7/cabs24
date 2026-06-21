<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TravellerAuthenticated
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('traveller')->check()) {
            return redirect()->route('traveller.login')
                ->with('error', 'Please login to access this page.');
        }

        return $next($request);
    }
}
