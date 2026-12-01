<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;

/**
 * The storefront (Vercel) forwards /api calls here, so for /api the client IP comes from X-Forwarded-For.
 * Everything else (the admin) is reached directly: there the header is ignored, so nobody can fake their IP
 * to get around the login limits or to write a false IP into the audit log.
 */
class TrustStorefrontProxy extends TrustProxies
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->is('api/*')) {
            Request::setTrustedProxies([], $this->getTrustedHeaderNames());
            return $next($request);
        }
        return parent::handle($request, $next);
    }
}
