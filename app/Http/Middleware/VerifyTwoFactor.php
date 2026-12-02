<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class VerifyTwoFactor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): Response  $next
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // If the user is logged in but hasn't completed 2FA
        if (Auth::check() && session('auth.two_factor_pending')) {
            // Allow access to the 2FA entry page, the verification submission, and the logout route
            if ($request->routeIs('two_factor.show') || $request->routeIs('two_factor.verify') || $request->routeIs('logout')) {
                return $next($request);
            }
            return redirect()->route('two_factor.show');
        }

        return $next($request);
    }
}

