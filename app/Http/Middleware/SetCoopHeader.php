<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetCoopHeader
{
    /**
     * Handle an incoming request.
     * Set Cross-Origin-Opener-Policy header to allow Google Sign-In popup to work
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);
        
        // Set COOP header to allow popup communication
        // This is required for Google Sign-In popup mode to work
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin-allow-popups');
        
        return $response;
    }
}

