<?php

namespace App\Services;

use App\Models\Tenant;
use Illuminate\Support\Arr;

class TenantSecurityService
{
    public function getEffectiveSettings(?Tenant $tenant): array
    {
        $defaults = config('security.defaults');
        $overrides = $tenant?->security_settings ?? [];
        return array_replace_recursive($defaults, $overrides);
    }

    public function isOptionEnabled(Tenant $tenant, string $key, bool $default = false): bool
    {
        $settings = $this->getEffectiveSettings($tenant);
        return (bool) Arr::get($settings, $key, $default);
    }
}
