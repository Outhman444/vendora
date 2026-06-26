<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SkipTenancyForCentralRoutes
{
    public function handle(Request $request, Closure $next)
    {
        // Get the central domain from config
        $centralDomains = config('tenancy.central_domains', []);
        $requestDomain = $request->getHost();

        // Skip tenancy initialization for central domain routes
        if (in_array($requestDomain, $centralDomains)) {
            return $next($request);
        }

        // If no central domains configured, skip tenancy for root path
        if (empty($centralDomains) && $request->is('/')) {
            return $next($request);
        }

        // Apply tenancy middleware for other routes
        return $next($request);
    }
}
