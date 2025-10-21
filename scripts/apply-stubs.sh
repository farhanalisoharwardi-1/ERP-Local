#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "$0")" && pwd)/.."

copy_file() {
  local src="$1"; shift
  local dest="$1"; shift
  local dest_dir
  dest_dir="$(dirname "$dest")"
  mkdir -p "$dest_dir"
  cp -n "$src" "$dest" || true
}

# Configs
copy_file "$ROOT_DIR/stubs/laravel/config/tenancy.php" "$ROOT_DIR/config/tenancy.php"
copy_file "$ROOT_DIR/stubs/laravel/config/security.php" "$ROOT_DIR/config/security.php"

# Providers
copy_file "$ROOT_DIR/stubs/laravel/app/Providers/TenancyServiceProvider.php" "$ROOT_DIR/app/Providers/TenancyServiceProvider.php"

# Tenancy
copy_file "$ROOT_DIR/stubs/laravel/app/Tenancy/TenantResolver.php" "$ROOT_DIR/app/Tenancy/TenantResolver.php"
copy_file "$ROOT_DIR/stubs/laravel/app/Http/Middleware/IdentifyTenant.php" "$ROOT_DIR/app/Http/Middleware/IdentifyTenant.php"
copy_file "$ROOT_DIR/stubs/laravel/app/Models/Scopes/TenantScope.php" "$ROOT_DIR/app/Models/Scopes/TenantScope.php"
copy_file "$ROOT_DIR/stubs/laravel/app/Models/Traits/BelongsToTenant.php" "$ROOT_DIR/app/Models/Traits/BelongsToTenant.php"
copy_file "$ROOT_DIR/stubs/laravel/app/Models/Tenant.php" "$ROOT_DIR/app/Models/Tenant.php"

# RBAC models
copy_file "$ROOT_DIR/stubs/laravel/app/Models/Module.php" "$ROOT_DIR/app/Models/Module.php"
copy_file "$ROOT_DIR/stubs/laravel/app/Models/Submodule.php" "$ROOT_DIR/app/Models/Submodule.php"
copy_file "$ROOT_DIR/stubs/laravel/app/Models/Privilege.php" "$ROOT_DIR/app/Models/Privilege.php"
copy_file "$ROOT_DIR/stubs/laravel/app/Models/Group.php" "$ROOT_DIR/app/Models/Group.php"

# Migrations
copy_file "$ROOT_DIR/stubs/laravel/database/migrations/2025_01_01_000000_create_tenants_table.php" "$ROOT_DIR/database/migrations/2025_01_01_000000_create_tenants_table.php"
copy_file "$ROOT_DIR/stubs/laravel/database/migrations/2025_01_01_000100_add_cnic_and_tenant_to_users_table.php" "$ROOT_DIR/database/migrations/2025_01_01_000100_add_cnic_and_tenant_to_users_table.php"
copy_file "$ROOT_DIR/stubs/laravel/database/migrations/2025_01_01_000200_create_modules_and_privileges_tables.php" "$ROOT_DIR/database/migrations/2025_01_01_000200_create_modules_and_privileges_tables.php"

chmod +x "$ROOT_DIR/scripts/apply-stubs.sh"

echo "Stubs copied. Be sure to register TenancyServiceProvider in config/app.php providers."
