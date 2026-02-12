<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // User Management
            'view_users',
            'create_users',
            'edit_users',
            'delete_users',

            // Buyer Management
            'view_buyers',
            'create_buyers',
            'edit_buyers',
            'delete_buyers',
            'verify_buyers',

            // Vendor Management
            'view_vendors',
            'create_vendors',
            'edit_vendors',
            'delete_vendors',
            'verify_vendors',

            // Product Management
            'view_products',
            'create_products',
            'edit_products',
            'delete_products',
            'view_categories',
            'create_categories',
            'edit_categories',
            'delete_categories',

            // Order Management
            'view_orders',
            'create_orders',
            'edit_orders',
            'cancel_orders',
            'process_orders',
            'view_order_reports',
            'export_orders',

            // Invoice Management
            'view_invoices',
            'create_invoices',
            'edit_invoices',
            'delete_invoices',

            // Payment Management
            'view_payments',
            'create_payments',
            'edit_payments',
            'process_payments',

            // Inventory Management
            'view_inventory',
            'update_inventory',
            'manage_stock',

            // Reports
            'view_sales_reports',
            'view_purchase_reports',
            'view_analytics',

            // System Management
            'manage_settings',
            'view_logs',
            'manage_backups',

            // Platform Features
            'manage_commissions',
            'manage_subscriptions',
            'manage_integrations',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission, 'guard_name' => 'web']);
        }

        // Create roles and assign permissions
        $superAdminRole = Role::create(['name' => 'super_admin', 'guard_name' => 'web']);
        $superAdminRole->givePermissionTo(Permission::all());

        $adminRole = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $adminRole->givePermissionTo([
            'view_users',
            'create_users',
            'edit_users',
            'view_buyers',
            'create_buyers',
            'edit_buyers',
            'verify_buyers',
            'view_vendors',
            'create_vendors',
            'edit_vendors',
            'verify_vendors',
            'view_products',
            'create_products',
            'edit_products',
            'view_categories',
            'create_categories',
            'edit_categories',
            'view_orders',
            'edit_orders',
            'cancel_orders',
            'view_invoices',
            'create_invoices',
            'view_payments',
            'process_payments',
            'view_inventory',
            'view_sales_reports',
            'view_purchase_reports',
        ]);

        $vendorRole = Role::create(['name' => 'vendor', 'guard_name' => 'web']);
        $vendorRole->givePermissionTo([
            'view_products',
            'edit_products',
            'view_orders',
            'process_orders',
            'view_invoices',
            'create_invoices',
            'view_inventory',
            'update_inventory',
            'manage_stock',
            'view_sales_reports',
        ]);

        $buyerRole = Role::create(['name' => 'buyer', 'guard_name' => 'web']);
        $buyerRole->givePermissionTo([
            'view_products',
            'view_orders',
            'create_orders',
            'cancel_orders',
            'view_invoices',
            'view_payments',
            'create_payments',
        ]);

        $operationsRole = Role::create(['name' => 'operations', 'guard_name' => 'web']);
        $operationsRole->givePermissionTo([
            'view_orders',
            'process_orders',
            'view_invoices',
            'view_payments',
            'view_inventory',
        ]);
    }
}
