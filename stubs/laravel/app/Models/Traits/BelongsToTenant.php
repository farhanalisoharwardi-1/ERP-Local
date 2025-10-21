<?php

namespace App\Models\Traits;

use App\Models\Scopes\TenantScope;
use App\Tenancy\TenantResolver;

trait BelongsToTenant
{
    public static function bootBelongsToTenant(): void
    {
        static::addGlobalScope(new TenantScope());

        static::creating(function ($model): void {
            $tenantId = app(TenantResolver::class)->getCurrentTenantId();
            if ($tenantId && empty($model->tenant_id)) {
                $model->tenant_id = $tenantId;
            }
        });
    }

    public function initializeBelongsToTenant(): void
    {
        $this->fillable[] = 'tenant_id';
    }

    public function scopeWithAllTenants($query)
    {
        return $query->withoutGlobalScope(TenantScope::class);
    }
}
