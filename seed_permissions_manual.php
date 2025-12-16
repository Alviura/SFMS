<?php
/**
 * Manual Permissions Seeder - Standalone Script
 * Run this if regular seeder fails due to bootstrap/cache issues
 * 
 * Usage: php seed_permissions_manual.php
 */

// Load Laravel
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

echo "========================================\n";
echo "PFMS Manual Permissions Seeder\n";
echo "========================================\n\n";

try {
    // Reset cached roles and permissions
    app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    echo "✓ Cache cleared\n";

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
    echo "\nCreating permissions...\n";
    $createdCount = 0;
    foreach ($permissions as $permission) {
        Permission::firstOrCreate(['name' => $permission]);
        $createdCount++;
        if ($createdCount % 10 == 0) {
            echo "  Created $createdCount permissions...\n";
        }
    }
    echo "✓ Total Permissions Created: " . count($permissions) . "\n\n";

    // Define Roles and Assign Permissions
    echo "Creating roles...\n";
    
    // 1. SUPER ADMIN - Full Access
    $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
    $superAdmin->givePermissionTo(Permission::all());
    echo "✓ super_admin role created with all permissions\n";

    // 2. FARM MANAGER - Farm Operations
    $farmManager = Role::firstOrCreate(['name' => 'farm_manager']);
    $farmManager->syncPermissions([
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
    echo "✓ farm_manager role created\n";

    // 3. PRODUCTION SUPERVISOR - Daily Operations
    $productionSupervisor = Role::firstOrCreate(['name' => 'production_supervisor']);
    $productionSupervisor->syncPermissions([
        'view_batches', 'view_houses',
        'view_production_records', 'create_production_records', 'edit_production_records',
        'view_egg_collections', 'create_egg_collections', 'edit_egg_collections',
        'view_feed_issuances', 'create_feed_issuances',
        'view_health_records', 'create_health_records',
        'view_staff_assignments',
    ]);
    echo "✓ production_supervisor role created\n";

    // 4. HEALTH OFFICER - Health Management
    $healthOfficer = Role::firstOrCreate(['name' => 'health_officer']);
    $healthOfficer->syncPermissions([
        'view_batches', 'view_health_records', 'create_health_records', 
        'edit_health_records', 'view_vaccination_schedules', 
        'create_vaccination_schedules', 'edit_vaccination_schedules',
    ]);
    echo "✓ health_officer role created\n";

    // 5. INVENTORY MANAGER - Stock Management
    $inventoryManager = Role::firstOrCreate(['name' => 'inventory_manager']);
    $inventoryManager->syncPermissions([
        'view_inventory', 'create_inventory', 'edit_inventory',
        'view_warehouses', 'create_warehouses', 'edit_warehouses',
        'view_inventory_transactions', 'create_inventory_transactions',
        'view_feeds', 'create_feeds', 'edit_feeds',
    ]);
    echo "✓ inventory_manager role created\n";

    // 6. SALES OFFICER - Customer & Sales
    $salesOfficer = Role::firstOrCreate(['name' => 'sales_officer']);
    $salesOfficer->syncPermissions([
        'view_customers', 'create_customers', 'edit_customers',
        'view_orders', 'create_orders', 'edit_orders', 'confirm_orders',
        'view_invoices', 'create_invoices', 'send_invoices',
        'view_payments', 'create_payments',
    ]);
    echo "✓ sales_officer role created\n";

    // 7. ACCOUNTANT - Financial Management
    $accountant = Role::firstOrCreate(['name' => 'accountant']);
    $accountant->syncPermissions([
        'view_batch_costs', 'calculate_batch_costs',
        'view_financial_reports', 'view_analytics', 'view_profitability',
        'view_invoices', 'view_payments',
    ]);
    echo "✓ accountant role created\n";

    // 8. FARM WORKER - Limited Access
    $farmWorker = Role::firstOrCreate(['name' => 'farm_worker']);
    $farmWorker->syncPermissions([
        'view_batches', 'view_production_records',
        'view_egg_collections', 'view_feed_issuances',
    ]);
    echo "✓ farm_worker role created\n";

    echo "\n========================================\n";
    echo "SUCCESS!\n";
    echo "========================================\n";
    echo "PFMS Permissions and Roles seeded successfully!\n";
    echo "Roles created: super_admin, farm_manager, production_supervisor, health_officer, inventory_manager, sales_officer, accountant, farm_worker\n";
    echo "Total Permissions: " . Permission::count() . "\n";
    echo "Total Roles: " . Role::count() . "\n";
    echo "========================================\n\n";
    
    echo "Next steps:\n";
    echo "1. Assign role to your admin user:\n";
    echo "   php artisan tinker\n";
    echo "   \$user = App\\Models\\User::find(1);\n";
    echo "   \$user->assignRole('super_admin');\n\n";
    
} catch (\Exception $e) {
    echo "\n========================================\n";
    echo "ERROR!\n";
    echo "========================================\n";
    echo "Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
    exit(1);
}
