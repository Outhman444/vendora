<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Stancl\Tenancy\Contracts\TenantCouldNotBeIdentifiedException;
use Stancl\Tenancy\Middleware\IdentificationMiddleware;
use Stancl\Tenancy\Resolvers\DomainTenantResolver;
use Stancl\Tenancy\Tenancy;

class InitializeTenancyByDomain extends IdentificationMiddleware
{
    /** @var callable|null */
    public static $onFail;

    /** @var Tenancy */
    protected $tenancy;

    /** @var DomainTenantResolver */
    protected $resolver;

    public function __construct(Tenancy $tenancy, DomainTenantResolver $resolver)
    {
        $this->tenancy = $tenancy;
        $this->resolver = $resolver;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        // Skip tenancy initialization for localhost and IP addresses in development
        $host = $request->getHost();
        if (app()->environment('local') && (str_contains($host, 'localhost') || filter_var($host, FILTER_VALIDATE_IP))) {
            return $next($request);
        }

        // Skip tenancy initialization for root path when no central domains are configured
        if ($request->is('/') && empty(config('tenancy.central_domains', []))) {
            return $next($request);
        }
        
        return $this->initializeTenancy(
            $request, $next, $host
        );
    }

    public function initializeTenancy($request, $next, ...$resolverArguments)
    {
        $centralDomains = config('tenancy.central_domains', []);
        $currentHost = $request->getHost();
        
        // Skip tenancy for admin domains
        if (in_array($currentHost, config('tenancy.admin_domains'))) {
            return $next($request);
        }
        
        // If current host is a central domain, skip tenancy
        if (!empty($centralDomains) && in_array($currentHost, $centralDomains)) {
            return $next($request);
        }
        
        // If no central domains configured, only initialize tenancy if we can resolve a tenant
        // This allows localhost to work without central domain configuration
        if (empty($centralDomains)) {
            try {
                $tenant = $this->resolver->resolve(...$resolverArguments);
                if ($tenant) {
                    $this->tenancy->initialize($tenant);
                }
            } catch (TenantCouldNotBeIdentifiedException $e) {
                // Continue without tenancy if tenant cannot be identified
                return $next($request);
            }
            return $next($request);
        }
        
        // If central domains are configured and current host is not one of them, initialize tenancy
        try {
            $this->tenancy->initialize(
                $this->resolver->resolve(...$resolverArguments)
            );
        } catch (TenantCouldNotBeIdentifiedException $e) {
            $onFail = static::$onFail ?? function ($e) {
                throw $e;
            };
            return $onFail($e, $request, $next);
        }

        return $next($request);
    }
}
