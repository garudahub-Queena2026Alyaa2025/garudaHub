<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set(
            'X-Frame-Options',
            'DENY'
        );

        $response->headers->set(
        'Content-Security-Policy',
        "default-src 'self'; frame-ancestors 'none'; form-action 'self'; base-uri 'self';"
        );

        return $response;
    }
}
