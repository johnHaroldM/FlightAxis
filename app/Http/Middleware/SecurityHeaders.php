<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SecurityHeaders
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        // Common security headers
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'no-referrer-when-downgrade');
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=()');

        if (app()->isLocal()) {
    // =====================
    // DEV (Vite + CDN)
    // =====================
    $csp = implode('; ', [
        "default-src 'self' http://127.0.0.1:5173 https: data:",
        "script-src 'self' http://127.0.0.1:5173 https://cdn.jsdelivr.net 'unsafe-inline' 'unsafe-eval'",
        "style-src 'self' http://127.0.0.1:5173 https://cdn.jsdelivr.net 'unsafe-inline'",
        "font-src 'self' https://cdn.jsdelivr.net data:",
        "img-src 'self' data: blob:",
        "connect-src 'self' http://127.0.0.1:5173 ws://127.0.0.1:5173 wss://127.0.0.1:5173 https://cdn.jsdelivr.net"
    ]);

    $response->headers->set('Content-Security-Policy', $csp);
} else {
            // =====================
            // PROD (locked down)
            // =====================
           $csp = implode('; ', [
                "default-src 'self' https: data:",
                "script-src 'self' https://cdn.jsdelivr.net 'unsafe-inline' 'unsafe-eval'",
                "style-src 'self' https://cdn.jsdelivr.net 'unsafe-inline'",
                "font-src 'self' https://cdn.jsdelivr.net data:",
                "img-src 'self' data:",
                "connect-src 'self' https:"
            ]);


            $response->headers->set('Content-Security-Policy', $csp);

            // HSTS ONLY in production
            $response->headers->set(
                'Strict-Transport-Security',
                'max-age=31536000; includeSubDomains'
            );
        }

        return $response;
    }
}
