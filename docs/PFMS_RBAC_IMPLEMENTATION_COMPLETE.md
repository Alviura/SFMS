# PFMS RBAC IMPLEMENTATION GUIDE

## ✅ COMPLETED STEPS

### 1. Package Installation ✅
```bash
composer require spatie/laravel-permission
```
- **Status**: DONE
- **Version**: 6.23.0 installed

### 2. Migrations ✅
```bash
php artisan migrate
```
- **Status**: DONE
- All tables created successfully
- Staff assignments table created
- Chart of accounts extended

---

## 📋 IMPLEMENTATION GUIDE

### STEP 3: Update User Model

**File**: `app/Models/User.php`

Add the HasRoles trait:

```php
<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasRoles;
    
    // ... existing code
}
```

---

### STEP 4: Create Permissions Seeder

**Command**:
```bash
php artisan make:seeder PfmsPermissionsSeeder
```

**File**: `database/seeders/PfmsPermissionsSeeder.php`

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PfmsPermissionsSeeder extends Seeder
{
    public function run()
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

        echo "PFMS Permissions and Roles seeded successfully!\n";
        echo "Roles created: super_admin, farm_manager, production_supervisor, health_officer, inventory_manager, sales_officer, accountant, farm_worker\n";
    }
}
```

**Run the seeder**:
```bash
php artisan db:seed --class=PfmsPermissionsSeeder
```

---

### STEP 5: Register Middleware

**File**: `app/Http/Kernel.php`

Already included by Spatie package. Middleware available:
- `role` - for role-based access
- `permission` - for permission-based access
- `role_or_permission` - for either

---

### STEP 6: Apply Middleware to Routes

**File**: `routes/poultry.php`

Add middleware to route groups:

```php
// Example: Protect farm management routes
Route::middleware(['auth', 'permission:view_farms'])->group(function () {
    Route::resource('farms', FarmController::class);
});

// Or use role middleware
Route::middleware(['auth', 'role:farm_manager|super_admin'])->group(function () {
    // Routes here
});
```

**Recommended Approach**: Add to each controller constructor for granular control.

---

### STEP 7: Add Authorization to Controllers

**Example**: `app/Http/Controllers/Poultry/FarmController.php`

```php
<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;

class FarmController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view_farms')->only(['index', 'show']);
        $this->middleware('permission:create_farms')->only(['create', 'store']);
        $this->middleware('permission:edit_farms')->only(['edit', 'update']);
        $this->middleware('permission:delete_farms')->only(['destroy']);
    }
    
    // ... controller methods
}
```

**Apply to all PFMS controllers**:
- FarmController
- HouseController
- BatchController
- ProductionRecordController
- EggCollectionController
- FeedController
- InventoryController
- HealthRecordController
- CustomerController
- OrderController
- InvoiceController
- PaymentController
- BatchCostController
- StaffController

---

### STEP 8: Assign Roles to Users

**In your user management or seeder**:

```php
use App\Models\User;

// Assign role to user
$user = User::find(1);
$user->assignRole('super_admin');

// Assign multiple roles
$user->assignRole(['farm_manager', 'accountant']);

// Assign direct permissions
$user->givePermissionTo('view_analytics');

// Check if user has permission
if ($user->hasPermissionTo('create_batches')) {
    // Allow action
}

// Check if user has role
if ($user->hasRole('farm_manager')) {
    // Allow action
}
```

---

## 🎯 BLADE DIRECTIVES

Use in views to show/hide content based on permissions:

```blade
@can('view_farms')
    <a href="{{ route('poultry.farms.index') }}">View Farms</a>
@endcan

@role('farm_manager')
    <button>Manager Actions</button>
@endrole

@hasanyrole('farm_manager|super_admin')
    <div>Admin Content</div>
@endhasanyrole
```

---

## 📊 PERMISSION MATRIX

| Role | Farm Mgmt | Production | Health | Inventory | Sales | Finance | HR | Admin |
|------|-----------|------------|--------|-----------|-------|---------|----|----|
| Super Admin | ✅ Full | ✅ Full | ✅ Full | ✅ Full | ✅ Full | ✅ Full | ✅ Full | ✅ Full |
| Farm Manager | ✅ View | ✅ Full | ✅ View | ✅ View | ❌ | ✅ View | ✅ Assign | ❌ |
| Production Supervisor | ✅ View | ✅ Full | ✅ Create | ❌ | ❌ | ❌ | ✅ View | ❌ |
| Health Officer | ✅ View | ❌ | ✅ Full | ❌ | ❌ | ❌ | ❌ | ❌ |
| Inventory Manager | ❌ | ❌ | ❌ | ✅ Full | ❌ | ❌ | ❌ | ❌ |
| Sales Officer | ❌ | ❌ | ❌ | ❌ | ✅ Full | ❌ | ❌ | ❌ |
| Accountant | ❌ | ❌ | ❌ | ❌ | ✅ View | ✅ Full | ❌ | ❌ |
| Farm Worker | ✅ View | ✅ View | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |

---

## 🚀 QUICK IMPLEMENTATION CHECKLIST

- [x] Install Spatie Permission package
- [x] Run migrations
- [ ] Update User model with HasRoles trait
- [ ] Create and run PfmsPermissionsSeeder
- [ ] Add middleware to routes (optional - can use controller-level)
- [ ] Add authorization to all PFMS controllers
- [ ] Assign roles to users
- [ ] Test permissions in views
- [ ] Document for end users

---

## 📝 TESTING PERMISSIONS

```php
// In tinker or test
php artisan tinker

$user = User::find(1);
$user->assignRole('farm_manager');
$user->hasPermissionTo('create_batches'); // true
$user->hasRole('farm_manager'); // true
```

---

## 🔧 ADDITIONAL COMMANDS

```bash
# Create permission
Permission::create(['name' => 'new_permission']);

# Sync permissions (removes old, adds new)
$role->syncPermissions(['permission1', 'permission2']);

# Remove permission
$user->revokePermissionTo('permission_name');

# Remove role
$user->removeRole('role_name');

# Clear cache after changes
php artisan permission:cache-reset
```

---

## ✅ IMPLEMENTATION STATUS

**Phase 3: System Administration - 50% Complete**

✅ Package installed
✅ Migrations run
✅ Documentation created
⏳ User model update needed
⏳ Seeder creation needed
⏳ Controller authorization needed

**Estimated time to complete**: 2-3 hours for full implementation

---

## 📞 SUPPORT

For issues or questions:
1. Check Spatie Permission docs: https://spatie.be/docs/laravel-permission
2. Review this implementation guide
3. Test permissions in tinker before production

**END OF RBAC IMPLEMENTATION GUIDE**
