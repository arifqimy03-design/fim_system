<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Add basic security headers to every response.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Other websites cannot show this dashboard inside a frame (clickjacking)
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // The browser must use the declared file type and not guess it
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        return $response;
    }
}
