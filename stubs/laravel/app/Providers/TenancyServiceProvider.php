<?php

namespace App\Providers;

use App\Http\Middleware\IdentifyTenant;
use App\Tenancy\TenantResolver;
use Illuminate\Support\ServiceProvider;

class TenancyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(TenantResolver::class, function ($app) {
            return new TenantResolver();
        });

        $this->mergeConfigFrom(base_path('config/tenancy.php'), 'tenancy');
        $this->mergeConfigFrom(base_path('config/security.php'), 'security');
    }

    public function boot(): void
    {
        $router = $this->app['router'];
        $router->aliasMiddleware('tenant', IdentifyTenant::class);

        $this->publishes([
            __DIR__.'/../../config/tenancy.php' => config_path('tenancy.php'),
            __DIR__.'/../../config/security.php' => config_path('security.php'),
        ], 'config');
    }
}
