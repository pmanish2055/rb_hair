<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ContentSecurityPolicyMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $policy = implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.tailwindcss.com https://cdnjs.cloudflare.com https://connect.facebook.net https://ajax.googleapis.com https://code.jquery.com https://oss.maxcdn.com https://maps.googleapis.com https://static.cloudflareinsights.com",
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com",
            "font-src 'self' data: https://fonts.gstatic.com https://cdnjs.cloudflare.com",
            "img-src 'self' data: blob: https://lh3.googleusercontent.com https://images.assetsdelivery.com https://maps.gstatic.com https://*.googleapis.com https://www.google.com https://maps.google.com",
            "connect-src 'self' https://static.cloudflareinsights.com https://maps.googleapis.com https://cdnjs.cloudflare.com https://connect.facebook.net https://cdn.tailwindcss.com",
            "frame-src 'self' https://www.google.com https://maps.google.com https://www.youtube.com https://www.openstreetmap.org",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
        ]);

        $response->headers->set('Content-Security-Policy', $policy);

        return $response;
    }
}
