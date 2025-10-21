<?php

namespace App\Tenancy;

use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TenantResolver
{
    private static ?int $currentTenantId = null;

    public function setCurrentTenantId(?int $tenantId): void
    {
        self::$currentTenantId = $tenantId;
    }

    public function getCurrentTenantId(): ?int
    {
        return self::$currentTenantId;
    }

    public function resolveFromRequest(Request $request): ?int
    {
        $driver = config('tenancy.identification.driver', 'subdomain');

        if ($driver === 'header') {
            $key = config('tenancy.identification.header_key', 'X-Tenant');
            $slug = $request->header($key);
            return $this->resolveBySlug($slug);
        }

        if ($driver === 'query') {
            $key = config('tenancy.identification.query_key', 'tenant');
            $slug = $request->query($key);
            return $this->resolveBySlug($slug);
        }

        if ($driver === 'session') {
            $tenantId = $request->session()->get(config('tenancy.identification.session_key', 'tenant_id'));
            return is_numeric($tenantId) ? (int) $tenantId : null;
        }

        // Default: subdomain resolution
        $host = $request->getHost();
        $centralDomains = (array) config('tenancy.central_domains', []);
        if (in_array($host, $centralDomains, true)) {
            return config('tenancy.fallback_tenant_id');
        }

        // Extract subdomain from host: subdomain.domain.tld
        $parts = explode('.', $host);
        if (count($parts) < 3) {
            return config('tenancy.fallback_tenant_id');
        }

        $subdomain = $parts[0];
        if ($subdomain === 'www') {
            $subdomain = $parts[1] ?? null;
        }

        return $this->resolveBySlug($subdomain);
    }

    public function resolveBySlug(?string $slug): ?int
    {
        if (! $slug) {
            return config('tenancy.fallback_tenant_id');
        }

        $tenant = Tenant::query()->where('slug', Str::of($slug)->lower())->first();
        return $tenant?->id ?? config('tenancy.fallback_tenant_id');
    }
}
