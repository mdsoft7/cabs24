<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ModuleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $moduleSlug): Response
    {
        if (!auth()->check()) {
            abort(401);
        }

        if (!auth()->user()->hasModule($moduleSlug)) {
            abort(403, 'You do not have access to this module.');
        }

        return $next($request);
    }
}
