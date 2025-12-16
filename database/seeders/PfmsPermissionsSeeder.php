<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PfmsPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define PFMS Permissions by Module
        $permissions = [
            // Farm Management
            'view_farms', 'create_farms', 'edit_farms', 'delete_farms',
            'view_houses', 'create_houses', 'edit_houses', 'delete_houses',
            'view_production_cycles', 'create_production_cycles', 'edit_production_cycles',
            
            // Batch Management
            'view_batches', 'create_batches', 'edit_batches', 'delete_batches',
            'view_production_records', 'create_production_records', 'edit_production_records',
            'view_egg_collections', 'create_egg_collections', 'edit_egg_collections',
            'view_harvest_records', 'create_harvest_records', 'edit_harvest_records',
            
            // Feed Management
            'view_feeds', 'create_feeds', 'edit_feeds', 'delete_feeds',
            'view_feed_issuances', 'create_feed_issuances', 'edit_feed_issuances',
            
            // Health Management
            'view_health_records', 'create_health_records', 'edit_health_records',
            'view_vaccination_schedules', 'create_vaccination_schedules', 'edit_vaccination_schedules',
            
            // Inventory Management
            'view_inventory', 'create_inventory', 'edit_inventory', 'delete_inventory',
            'view_warehouses', 'create_warehouses', 'edit_warehouses', 'delete_warehouses',
            'view_inventory_transactions', 'create_inventory_transactions',
            
            // Sales & Distribution
            'view_customers', 'create_customers', 'edit_customers', 'delete_customers',
            'view_orders', 'create_orders', 'edit_orders', 'delete_orders', 'confirm_orders',
            'view_invoices', 'create_invoices', 'edit_invoices', 'send_invoices',
            'view_payments', 'create_payments', 'edit_payments',
            
            // Cost Management
            'view_batch_costs', 'create_batch_costs', 'edit_batch_costs', 'calculate_batch_costs',
            
            // Financial Management
            'view_financial_reports', 'view_analytics', 'view_profitability',
            
            // HR Management
            'view_staff_assignments', 'create_staff_assignments', 'edit_staff_assignments', 
            'delete_staff_assignments', 'complete_staff_assignments',
            
            // System Administration
            'manage_users', 'manage_roles', 'manage_permissions', 'view_activity_logs',
            'manage_system_settings',
        ];

        // Create all permissions
        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Define Roles and Assign Permissions
        
        // 1. SUPER ADMIN - Full Access
        $superAdmin = Role::create(['name' => 'super_admin']);
        $superAdmin->givePermissionTo(Permission::all());

        // 2. FARM MANAGER - Farm Operations
        $farmManager = Role::create(['name' => 'farm_manager']);
        $farmManager->givePermissionTo([
            'view_farms', 'view_houses', 'view_production_cycles',
            'view_batches', 'create_batches', 'edit_batches',
            'view_production_records', 'create_production_records', 'edit_production_records',
            'view_egg_collections', 'create_egg_collections', 'edit_egg_collections',
            'view_feeds', 'view_feed_issuances', 'create_feed_issuances',
            'view_health_records', 'view_vaccination_schedules',
            'view_inventory', 'view_warehouses',
            'view_staff_assignments', 'create_staff_assignments', 'edit_staff_assignments',
            'view_batch_costs', 'view_analytics',
        ]);

        // 3. PRODUCTION SUPERVISOR - Daily Operations
        $productionSupervisor = Role::create(['name' => 'production_supervisor']);
        $productionSupervisor->givePermissionTo([
            'view_batches', 'view_houses',
            'view_production_records', 'create_production_records', 'edit_production_records',
            'view_egg_collections', 'create_egg_collections', 'edit_egg_collections',
            'view_feed_issuances', 'create_feed_issuances',
            'view_health_records', 'create_health_records',
            'view_staff_assignments',
        ]);

        // 4. HEALTH OFFICER - Health Management
        $healthOfficer = Role::create(['name' => 'health_officer']);
        $healthOfficer->givePermissionTo([
            'view_batches', 'view_health_records', 'create_health_records', 
            'edit_health_records', 'view_vaccination_schedules', 
            'create_vaccination_schedules', 'edit_vaccination_schedules',
        ]);

        // 5. INVENTORY MANAGER - Stock Management
        $inventoryManager = Role::create(['name' => 'inventory_manager']);
        $inventoryManager->givePermissionTo([
            'view_inventory', 'create_inventory', 'edit_inventory',
            'view_warehouses', 'create_warehouses', 'edit_warehouses',
            'view_inventory_transactions', 'create_inventory_transactions',
            'view_feeds', 'create_feeds', 'edit_feeds',
        ]);

        // 6. SALES OFFICER - Customer & Sales
        $salesOfficer = Role::create(['name' => 'sales_officer']);
        $salesOfficer->givePermissionTo([
            'view_customers', 'create_customers', 'edit_customers',
            'view_orders', 'create_orders', 'edit_orders', 'confirm_orders',
            'view_invoices', 'create_invoices', 'send_invoices',
            'view_payments', 'create_payments',
        ]);

        // 7. ACCOUNTANT - Financial Management
        $accountant = Role::create(['name' => 'accountant']);
        $accountant->givePermissionTo([
            'view_batch_costs', 'calculate_batch_costs',
            'view_financial_reports', 'view_analytics', 'view_profitability',
            'view_invoices', 'view_payments',
        ]);

        // 8. FARM WORKER - Limited Access
        $farmWorker = Role::create(['name' => 'farm_worker']);
        $farmWorker->givePermissionTo([
            'view_batches', 'view_production_records',
            'view_egg_collections', 'view_feed_issuances',
        ]);

        $this->command->info('PFMS Permissions and Roles seeded successfully!');
        $this->command->info('Roles created: super_admin, farm_manager, production_supervisor, health_officer, inventory_manager, sales_officer, accountant, farm_worker');
        $this->command->info('Total Permissions: ' . Permission::count());
        $this->command->info('Total Roles: ' . Role::count());
    }
}
