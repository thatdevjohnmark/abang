<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OperatorMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!auth('web')->check()) {
            return redirect()->route('login');
        }

        // Check if user is an operator
        $user = auth('web')->user();
        if ($user->user_type !== 'operator') {
            return redirect()->back()->with('error', 'Access denied. Only operators can access this page.');
        }

        return $next($request);
    }
}
