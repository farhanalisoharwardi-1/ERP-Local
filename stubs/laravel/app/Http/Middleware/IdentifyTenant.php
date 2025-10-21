<?php

namespace App\Http\Middleware;

use App\Tenancy\TenantResolver;
use Closure;
use Illuminate\Http\Request;

class IdentifyTenant
{
    public function __construct(private TenantResolver $resolver)
    {
    }

    public function handle(Request $request, Closure $next)
    {
        $tenantId = $this->resolver->resolveFromRequest($request);
        if ($tenantId) {
            $this->resolver->setCurrentTenantId($tenantId);
            app()->instance('tenant_id', $tenantId);
        }

        return $next($request);
    }
}
