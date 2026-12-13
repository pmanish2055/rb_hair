<?php

namespace App\Http\Middleware;

use Closure;

/**
 * Stops CDNs / reverse proxies (e.g. 20i StackCDN) from caching HTML pages.
 *
 * Dynamic Laravel pages must always be rendered fresh. Without this, the CDN
 * can keep serving an old copy of a page for months even after a deploy and
 * a Laravel cache clear.
 */
class PreventHtmlCaching
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        $contentType = (string) $response->headers->get('Content-Type', '');

        // Only touch HTML (and header-less responses such as redirects).
        if ($contentType === '' || stripos($contentType, 'text/html') !== false) {
            $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', '0');
            // CDN-specific directives: some edge caches (e.g. StackCDN in
            // front of this site) rewrite Cache-Control to a long TTL and
            // keep serving stale HTML for weeks. Surrogate/CDN-Cache-Control
            // are the standard way to tell that layer "never store this".
            $response->headers->set('Surrogate-Control', 'no-store');
            $response->headers->set('CDN-Cache-Control', 'no-store');
        }

        return $response;
    }
}
