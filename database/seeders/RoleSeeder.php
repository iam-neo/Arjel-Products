<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'manage_products',
            'edit_pricing_stock',
            'manage_categories',
            'manage_articles',
            'view_orders',
            'update_order_status',
            'issue_refunds_cancellations',
            'view_analytics',
            'manage_admins',
            'edit_settings',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 1. Owner / Super Admin
        $owner = Role::firstOrCreate(['name' => 'owner']);
        $owner->givePermissionTo(Permission::all());

        // 2. Content Manager
        $contentManager = Role::firstOrCreate(['name' => 'content_manager']);
        $contentManager->givePermissionTo([
            'manage_products',
            'manage_categories',
            'manage_articles',
        ]);

        // 3. Order Fulfillment
        $orderFulfillment = Role::firstOrCreate(['name' => 'order_fulfillment']);
        $orderFulfillment->givePermissionTo([
            'view_orders',
            'update_order_status',
        ]);

        // 4. Support Staff
        $supportStaff = Role::firstOrCreate(['name' => 'support_staff']);
        $supportStaff->givePermissionTo([
            'view_orders',
        ]);
    }
}
