<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Role permission rules:
     *
     * developer  → ALL permissions (full access, no restrictions)
     * admin      → All permissions EXCEPT:
     *                - view_activitylog          (developer-only feature)
     *                - view_dashboard_* widgets  (except the 2 listed in ADMIN_DASHBOARD_ALLOWED)
     * user       → No permissions by default
     */

    // Dashboard widgets admin can always see (without developer toggling them on)
    const ADMIN_DASHBOARD_ALLOWED = [
        'view_dashboard_products',
        'view_dashboard_orders',
        'view_dashboard_pending_orders',
        'view_dashboard_website_pages',
        'view_dashboard_recent_service_requests',
        'view_dashboard_recent_contact_submissions',
    ];

    // Vendor-exclusive permissions (supply chain modules)
    const VENDOR_PERMISSIONS = [
        'view_dashboard',
        'view_vendor', 'create_vendor', 'update_vendor', 'delete_vendor',
        'view_purchase', 'create_purchase', 'update_purchase', 'delete_purchase',
        'view_invoice', 'create_invoice',
    ];

    // Marketplace-vendor permissions (storefront sellers managing their own products/orders)
    const MARKETPLACE_VENDOR_PERMISSIONS = [
        'view_dashboard',
        'view_category', 'view_variation',
        'view_product', 'create_product', 'update_product', 'delete_product',
        'view_order',
    ];

    // Permissions admin is NOT allowed to have
    const ADMIN_EXCLUDED = [
        'view_activitylog',

        // Email Marketing (developer-only by default)
        'view_emaillist', 'create_emaillist', 'update_emaillist', 'delete_emaillist',
        'view_lead', 'create_lead', 'update_lead', 'delete_lead',
        'view_emailcampaign', 'create_emailcampaign', 'update_emailcampaign', 'delete_emailcampaign',

        // AI Insights (developer-only by default)
        'view_ai_insight',

        // Multi-Vendor (provided by the cms-builder/multi-vendor package, if
        // installed) -- excluded here as a no-op default; the package's own
        // multivendor:install command grants these to admin directly, which
        // wins as long as this seeder isn't re-run afterward.
        'view_subscriptionpackage', 'create_subscriptionpackage', 'update_subscriptionpackage', 'delete_subscriptionpackage',
        'view_vendorsubscription', 'create_vendorsubscription', 'update_vendorsubscription', 'delete_vendorsubscription',
        'view_vendorpayout', 'create_vendorpayout',

        // Vendor-exclusive supply chain (vendor role only)
        'view_vendor', 'create_vendor', 'update_vendor', 'delete_vendor',
        'view_purchase', 'create_purchase', 'update_purchase', 'delete_purchase',
        'view_invoice', 'create_invoice',

        // Dashboard widgets not in ADMIN_DASHBOARD_ALLOWED
        'view_dashboard_revenue',
        'view_dashboard_suppliers',
        'view_dashboard_purchases',
        'view_dashboard_users',
        'view_dashboard_revenue_chart',
        'view_dashboard_status_chart',
        'view_dashboard_top_products_chart',
        'view_dashboard_category_chart',
        'view_dashboard_recent_orders',
        'view_dashboard_recent_purchases',
        'view_dashboard_new_users',
        'view_dashboard_forecast_week',
        'view_dashboard_forecast_month',
        'view_dashboard_forecast_chart',
        'view_dashboard_reorder_predictions',
    ];

    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Dashboard widget permissions that don't come from a package installer.
        foreach (self::ADMIN_DASHBOARD_ALLOWED as $permissionName) {
            Permission::firstOrCreate(['name' => $permissionName, 'guard_name' => 'web']);
        }

        $allPermissions = Permission::all();

        // ── Developer → ALL permissions ───────────────────────────────────────
        $developerRole = Role::firstOrCreate(['name' => 'developer', 'guard_name' => 'web']);
        $developerRole->syncPermissions($allPermissions);
        $this->command->info('✔ developer → ' . $allPermissions->count() . ' permissions assigned');

        // ── Admin → All except excluded list ─────────────────────────────────
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $adminPermissions = $allPermissions->filter(
            fn($p) => !in_array($p->name, self::ADMIN_EXCLUDED)
        );
        $adminRole->syncPermissions($adminPermissions);
        $this->command->info('✔ admin     → ' . $adminPermissions->count() . ' permissions assigned');
        $this->command->info('  (excluded: view_activitylog + ' . (count(self::ADMIN_EXCLUDED) - 1) . ' dashboard widgets)');
        $this->command->info('  (dashboard allowed: ' . implode(', ', self::ADMIN_DASHBOARD_ALLOWED) . ')');

        // ── User → no permissions (clean slate) ───────────────────────────────
        $userRole = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);
        $userRole->syncPermissions([]);
        $this->command->info('✔ user      → 0 permissions (no default access)');

        // ── Vendor → marketplace-seller permissions (own products/orders only) ─
        $vendorRole = Role::firstOrCreate(['name' => 'vendor', 'guard_name' => 'web']);
        $vendorPermissions = $allPermissions->filter(
            fn($p) => in_array($p->name, self::MARKETPLACE_VENDOR_PERMISSIONS)
        );
        $vendorRole->syncPermissions($vendorPermissions);
        $this->command->info('✔ vendor    → ' . $vendorPermissions->count() . ' permissions assigned (marketplace scope)');

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $this->command->newLine();
        $this->command->info('Role permissions seeded successfully!');
    }
}
