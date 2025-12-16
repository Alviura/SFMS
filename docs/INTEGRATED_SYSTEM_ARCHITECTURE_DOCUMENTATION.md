# Integrated Farm Management System Architecture
## Comprehensive Documentation on Dairy-Poultry Integration

**Document Version:** 2.0  
**Last Updated:** November 13, 2025  
**System Status:** 100% Complete - Fully Integrated

---

## Table of Contents

1. [Executive Summary](#executive-summary)
2. [System Integration Overview](#system-integration-overview)
3. [Unified Admin Dashboard](#unified-admin-dashboard)
4. [Integrated Sidebar Navigation](#integrated-sidebar-navigation)
5. [Technical Architecture](#technical-architecture)
6. [Database Integration](#database-integration)
7. [Financial System Integration](#financial-system-integration)
8. [Role-Based Access Control](#role-based-access-control)
9. [Cross-System Features](#cross-system-features)
10. [Implementation Guide](#implementation-guide)

---

## 1. Executive Summary

The KingSmart Farm Management System is a fully integrated platform that manages **two distinct but interconnected farming operations**:

### **System A: Dairy Farm Management (Legacy System)**
- Cattle/Cow Management
- Milk Production Tracking
- Dairy Health Records
- Dairy Feed Management
- Breeding & Reproduction

### **System B: Poultry Farm Management System (PFMS)**
- Poultry Farm & House Management
- Batch Management (Broilers/Layers)
- Egg Collection & Grading
- Poultry Health Records
- Poultry Feed & Inventory Management

### **Integration Points**
Both systems share:
- **Unified Financial Accounting** (General Ledger, Chart of Accounts)
- **Employee Management** (HR, Payroll, Tasks)
- **Asset Management** (Vehicles, Equipment)
- **User Authentication & Authorization** (RBAC)
- **Reporting & Analytics Infrastructure**
- **Single Admin Dashboard** with cross-system visibility

---

## 2. System Integration Overview

### 2.1 Integration Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                    ADMIN/MAIN ADMIN                         │
│                   (Single Dashboard)                         │
└─────────────────────┬───────────────────────────────────────┘
                      │
        ┌─────────────┴─────────────┐
        │                           │
┌───────▼────────┐         ┌───────▼────────┐
│  DAIRY SYSTEM  │         │ POULTRY SYSTEM │
│   (System A)   │         │   (System B)   │
└───────┬────────┘         └───────┬────────┘
        │                           │
        └─────────────┬─────────────┘
                      │
        ┌─────────────▼─────────────┐
        │  SHARED INFRASTRUCTURE    │
        ├───────────────────────────┤
        │ • Financial Accounting    │
        │ • Employee Management     │
        │ • Asset Management        │
        │ • Authentication/RBAC     │
        │ • Reporting Engine        │
        └───────────────────────────┘
```

### 2.2 Key Integration Features

#### **Unified Management**
- Single point of control for both operations
- Consolidated financial reporting
- Cross-system resource allocation
- Integrated performance analytics

#### **Data Consistency**
- Shared reference data (employees, accounts, assets)
- Synchronized financial transactions
- Unified audit trail
- Consistent security policies

#### **Operational Efficiency**
- Reduced data duplication
- Streamlined workflows
- Centralized decision-making
- Comprehensive business intelligence

---

## 3. Unified Admin Dashboard

### 3.1 Dashboard Overview

The admin dashboard (`resources/views/dashboard/integrated-admin.blade.php`) provides a **comprehensive, real-time view** of both farming operations.

### 3.2 Dashboard Sections

#### **A. Operational Metrics (Top Cards)**

```php
┌──────────────────────────────────────────────────────────┐
│  DAIRY OPERATIONS          │    POULTRY OPERATIONS       │
├────────────────────────────┼─────────────────────────────┤
│ • Total Cows: 250          │ • Poultry Farms: 3          │
│ • Milk Today: 1,250 L      │ • Active Batches: 15        │
│ • Health Issues: 5         │ • Total Birds: 10,000       │
│                            │ • Eggs Today: 8,500         │
│                            │ • Health Issues: 2          │
└────────────────────────────┴─────────────────────────────┘
```

#### **B. Shared Resources**

```php
┌──────────────────────────────────────────────────────────┐
│  HUMAN RESOURCES           │    ASSET MANAGEMENT         │
├────────────────────────────┼─────────────────────────────┤
│ • Total Employees: 45      │ • Active Vehicles: 8/12     │
│ • Present Today: 42        │ • Equipment Status: Good    │
│ • Pending Tasks: 12        │                             │
└────────────────────────────┴─────────────────────────────┘
```

#### **C. Financial Summary (Integrated)**

```php
┌──────────────────────────────────────────────────────────┐
│              FINANCIAL OVERVIEW (Current Month)          │
├──────────────────────────────────────────────────────────┤
│  Dairy Revenue:    KSh 850,000.00                        │
│  Poultry Revenue:  KSh 650,000.00                        │
│  ────────────────────────────────                        │
│  Total Revenue:    KSh 1,500,000.00                      │
│                                                           │
│  Total Expenses:   KSh 950,000.00                        │
│  ══════════════════════════════                          │
│  Net Profit:       KSh 550,000.00                        │
└──────────────────────────────────────────────────────────┘
```

#### **D. System Alerts (Cross-System)**

```php
┌──────────────────────────────────────────────────────────┐
│                    SYSTEM ALERTS                         │
├──────────────────────────────────────────────────────────┤
│ ⚠️  DAIRY: 3 feed items below reorder level              │
│ ⚠️  POULTRY: 2 poultry feed items low stock              │
│ 🔴 DAIRY: 5 active health issues                         │
│ 🔴 POULTRY: 1 batch with high mortality (>5%)            │
│ ℹ️  DAIRY: 4 vaccinations due in next 3 days            │
│ ⚠️  POULTRY: Egg production dropped 15% today            │
└──────────────────────────────────────────────────────────┘
```

### 3.3 Dashboard Controller Implementation

**File:** `app/Http/Controllers/DashboardController.php`

```php
private function adminDashboard(&$data)
{
    // DAIRY OPERATIONS DATA
    $data['totalCows'] = Cow::where('status', 'active')->count();
    $data['milkToday'] = MilkRecord::whereDate('created_at', Carbon::today())
        ->sum('quantity');
    $data['dairyHealthIssues'] = HealthRecord::where('status', 'active')
        ->count();
    
    // POULTRY OPERATIONS DATA
    $data['poultryFarms'] = PoultryFarm::count();
    $data['activeBatches'] = PoultryBatch::where('status', 'active')->count();
    $data['totalBirds'] = PoultryBatch::where('status', 'active')
        ->sum('current_quantity');
    $data['eggsToday'] = EggCollection::whereDate('collection_date', Carbon::today())
        ->sum('total_eggs_collected');
    $data['poultryHealthIssues'] = PoultryHealthRecord::where('status', 'active')
        ->count();
    
    // SHARED RESOURCES
    $data['totalEmployees'] = Employee::count();
    $data['employeesPresent'] = EmployeeAttendance::whereDate('attendance_date', Carbon::today())
        ->where('status', 'present')->count();
    
    // FINANCIAL SUMMARY (INTEGRATED)
    $data['dairyRevenue'] = $this->getDairyRevenue();
    $data['poultryRevenue'] = $this->getPoultryRevenue();
    $data['totalRevenue'] = $data['dairyRevenue'] + $data['poultryRevenue'];
    $data['totalExpenses'] = $this->getTotalExpenses();
    $data['netProfit'] = $data['totalRevenue'] - $data['totalExpenses'];
    
    // CROSS-SYSTEM ALERTS
    $data['systemAlerts'] = array_merge(
        $this->getDairyAlerts(),
        $this->getPoultryAlerts()
    );
    
    $data['view'] = 'dashboard.integrated-admin';
}
```

---

## 4. Integrated Sidebar Navigation

### 4.1 Sidebar Structure for Admin

**File:** `config/adminlte.php` (Menu Configuration)

The sidebar is organized to provide clear separation while maintaining integration:

```php
[
    // DASHBOARD (Home)
    [
        'text' => 'Dashboard',
        'icon' => 'fas fa-tachometer-alt',
        'url'  => 'dashboard',
        'active' => ['dashboard', 'dashboard/*']
    ],
    
    // === DAIRY FARM OPERATIONS ===
    [
        'header' => 'DAIRY FARM MANAGEMENT',
        'can'    => 'view-dairy-operations'
    ],
    [
        'text' => 'Cattle Management',
        'icon' => 'fas fa-cow',
        'submenu' => [
            ['text' => 'All Cattle', 'url' => 'cows', 'icon' => 'fas fa-list'],
            ['text' => 'Add New Cow', 'url' => 'cows/create', 'icon' => 'fas fa-plus'],
            ['text' => 'Breeds', 'url' => 'breeds', 'icon' => 'fas fa-dna'],
        ],
    ],
    [
        'text' => 'Milk Production',
        'icon' => 'fas fa-glass-whiskey',
        'submenu' => [
            ['text' => 'Record Production', 'url' => 'milk-records/create'],
            ['text' => 'Production Records', 'url' => 'milk-records'],
            ['text' => 'Daily Reports', 'url' => 'milk-records/reports'],
        ],
    ],
    [
        'text' => 'Dairy Health',
        'icon' => 'fas fa-heartbeat',
        'submenu' => [
            ['text' => 'Health Records', 'url' => 'health-records'],
            ['text' => 'Vaccinations', 'url' => 'vaccinations'],
            ['text' => 'Treatments', 'url' => 'treatments'],
        ],
    ],
    [
        'text' => 'Dairy Breeding',
        'icon' => 'fas fa-venus-mars',
        'submenu' => [
            ['text' => 'Inseminations', 'url' => 'inseminations'],
            ['text' => 'Calvings', 'url' => 'calvings'],
            ['text' => 'Breeding Reports', 'url' => 'breeding/reports'],
        ],
    ],
    [
        'text' => 'Dairy Feed Management',
        'icon' => 'fas fa-seedling',
        'submenu' => [
            ['text' => 'Feed Inventory', 'url' => 'feeds'],
            ['text' => 'Feed Suppliers', 'url' => 'feed-suppliers'],
            ['text' => 'Feeding Records', 'url' => 'feeding-records'],
        ],
    ],
    
    // === POULTRY FARM OPERATIONS ===
    [
        'header' => 'POULTRY FARM MANAGEMENT',
        'can'    => 'view-poultry-operations'
    ],
    [
        'text' => 'Poultry Farms',
        'icon' => 'fas fa-warehouse',
        'submenu' => [
            ['text' => 'All Farms', 'url' => 'poultry/farms'],
            ['text' => 'Houses', 'url' => 'poultry/houses'],
            ['text' => 'Add New Farm', 'url' => 'poultry/farms/create'],
        ],
    ],
    [
        'text' => 'Batch Management',
        'icon' => 'fas fa-layer-group',
        'submenu' => [
            ['text' => 'Active Batches', 'url' => 'poultry/batches'],
            ['text' => 'Create Batch', 'url' => 'poultry/batches/create'],
            ['text' => 'Batch History', 'url' => 'poultry/batches/history'],
        ],
    ],
    [
        'text' => 'Egg Production',
        'icon' => 'fas fa-egg',
        'submenu' => [
            ['text' => 'Record Collection', 'url' => 'poultry/egg-collections/create'],
            ['text' => 'Collection Records', 'url' => 'poultry/egg-collections'],
            ['text' => 'Production Reports', 'url' => 'poultry/egg-collections/reports'],
        ],
    ],
    [
        'text' => 'Poultry Health',
        'icon' => 'fas fa-notes-medical',
        'submenu' => [
            ['text' => 'Health Records', 'url' => 'poultry/health-records'],
            ['text' => 'Vaccinations', 'url' => 'poultry/vaccinations'],
            ['text' => 'Mortality Tracking', 'url' => 'poultry/mortality'],
        ],
    ],
    [
        'text' => 'Poultry Feed & Inventory',
        'icon' => 'fas fa-boxes',
        'submenu' => [
            ['text' => 'Feed Inventory', 'url' => 'poultry/feeds'],
            ['text' => 'Feed Issuance', 'url' => 'poultry/feed-issuance'],
            ['text' => 'Other Inventory', 'url' => 'poultry/inventory'],
        ],
    ],
    
    // === SHARED RESOURCES ===
    [
        'header' => 'SHARED RESOURCES',
    ],
    [
        'text' => 'Employee Management',
        'icon' => 'fas fa-users',
        'submenu' => [
            ['text' => 'All Employees', 'url' => 'employees'],
            ['text' => 'Attendance', 'url' => 'employee-attendance'],
            ['text' => 'Payroll', 'url' => 'employee-payroll'],
            ['text' => 'Tasks', 'url' => 'employee-tasks'],
        ],
    ],
    [
        'text' => 'Asset Management',
        'icon' => 'fas fa-truck',
        'submenu' => [
            ['text' => 'Vehicles', 'url' => 'vehicles'],
            ['text' => 'Equipment', 'url' => 'equipment'],
            ['text' => 'Assets', 'url' => 'assets'],
        ],
    ],
    
    // === FINANCIAL MANAGEMENT (INTEGRATED) ===
    [
        'header' => 'FINANCIAL MANAGEMENT',
        'can'    => 'view-financials'
    ],
    [
        'text' => 'Accounting',
        'icon' => 'fas fa-calculator',
        'submenu' => [
            ['text' => 'Chart of Accounts', 'url' => 'chart-of-accounts'],
            ['text' => 'Journal Entries', 'url' => 'journals'],
            ['text' => 'General Ledger', 'url' => 'general-ledger'],
        ],
    ],
    [
        'text' => 'Dairy Financials',
        'icon' => 'fas fa-file-invoice-dollar',
        'submenu' => [
            ['text' => 'Milk Sales', 'url' => 'milk-sales'],
            ['text' => 'Dairy Expenses', 'url' => 'dairy-expenses'],
            ['text' => 'Dairy Reports', 'url' => 'dairy-financial-reports'],
        ],
    ],
    [
        'text' => 'Poultry Financials',
        'icon' => 'fas fa-money-bill-wave',
        'submenu' => [
            ['text' => 'Invoices', 'url' => 'poultry/invoices'],
            ['text' => 'Payments', 'url' => 'poultry/payments'],
            ['text' => 'Expenses', 'url' => 'poultry/expenses'],
            ['text' => 'Profitability', 'url' => 'poultry/profitability'],
        ],
    ],
    [
        'text' => 'Budgets',
        'icon' => 'fas fa-clipboard-list',
        'submenu' => [
            ['text' => 'All Budgets', 'url' => 'poultry/budgets'],
            ['text' => 'Budget vs Actual', 'url' => 'poultry/budgets/vs-actual'],
        ],
    ],
    
    // === ANALYTICS & REPORTS ===
    [
        'header' => 'ANALYTICS & REPORTS',
        'can'    => 'view-reports'
    ],
    [
        'text' => 'Production Analytics',
        'icon' => 'fas fa-chart-line',
        'submenu' => [
            ['text' => 'Dairy Analytics', 'url' => 'dairy/analytics'],
            ['text' => 'Poultry Analytics', 'url' => 'poultry/analytics/production'],
            ['text' => 'Comparative Analysis', 'url' => 'poultry/analytics/comparative'],
        ],
    ],
    [
        'text' => 'Financial Analytics',
        'icon' => 'fas fa-chart-pie',
        'submenu' => [
            ['text' => 'Financial Dashboard', 'url' => 'poultry/analytics/financial'],
            ['text' => 'Cash Flow', 'url' => 'poultry/analytics/financial/cash-flow'],
            ['text' => 'Profitability', 'url' => 'poultry/analytics/financial/profitability'],
        ],
    ],
    [
        'text' => 'Cost Reports',
        'icon' => 'fas fa-file-invoice',
        'submenu' => [
            ['text' => 'Cost Overview', 'url' => 'poultry/reports/cost'],
            ['text' => 'Feed Analysis', 'url' => 'poultry/reports/cost/feed-analysis'],
            ['text' => 'Variance Analysis', 'url' => 'poultry/reports/cost/variance'],
        ],
    ],
    [
        'text' => 'Report Builder',
        'icon' => 'fas fa-tools',
        'url'  => 'poultry/reports/builder',
    ],
    
    // === SYSTEM ADMINISTRATION ===
    [
        'header' => 'SYSTEM ADMINISTRATION',
        'can'    => 'manage-system'
    ],
    [
        'text' => 'User Management',
        'icon' => 'fas fa-user-shield',
        'submenu' => [
            ['text' => 'Users', 'url' => 'users'],
            ['text' => 'Roles & Permissions', 'url' => 'roles'],
        ],
    ],
    [
        'text' => 'System Settings',
        'icon' => 'fas fa-cog',
        'submenu' => [
            ['text' => 'General Settings', 'url' => 'settings/general'],
            ['text' => 'System Configuration', 'url' => 'settings/system'],
            ['text' => 'Backup & Restore', 'url' => 'settings/backup'],
        ],
    ],
]
```

### 4.2 Sidebar Features

#### **Visual Hierarchy**
- **Headers** separate major functional areas
- **Icons** provide visual cues for quick recognition
- **Submenus** organize related functionality
- **Active indicators** show current location

#### **Permission-Based Display**
```php
'can' => 'view-dairy-operations'  // Dairy sections
'can' => 'view-poultry-operations'  // Poultry sections
'can' => 'view-financials'  // Financial sections
'can' => 'view-reports'  // Analytics sections
'can' => 'manage-system'  // Admin sections
```

#### **Consistent Navigation Pattern**
- All major sections follow same structure
- List → Create → Reports pattern
- Breadcrumb support
- Quick access to common tasks

---

## 5. Technical Architecture

### 5.1 MVC Structure

```
app/
├── Http/Controllers/
│   ├── DashboardController.php (Integrated Dashboard)
│   ├── CowController.php (Dairy)
│   ├── MilkRecordController.php (Dairy)
│   └── Poultry/
│       ├── FarmController.php
│       ├── BatchController.php
│       ├── EggCollectionController.php
│       └── ... (other poultry controllers)
│
├── Models/
│   ├── Cow.php (Dairy)
│   ├── MilkRecord.php (Dairy)
│   ├── PoultryFarm.php (Poultry)
│   ├── PoultryBatch.php (Poultry)
│   ├── Employee.php (Shared)
│   ├── ChartOfAccount.php (Shared)
│   └── ... (other models)
│
├── Services/
│   ├── PoultryAccountingService.php
│   ├── CostAccountingService.php
│   └── ReportExportService.php
│
└── Listeners/
    ├── PostInvoiceToGL.php
    ├── PostPaymentToGL.php
    └── PostBatchCostsToGL.php
```

### 5.2 Route Organization

**Dairy Routes:** `routes/web.php`
```php
Route::prefix('dairy')->group(function() {
    Route::resource('cows', CowController::class);
    Route::resource('milk-records', MilkRecordController::class);
    // ... other dairy routes
});
```

**Poultry Routes:** `routes/poultry.php`
```php
Route::prefix('poultry')->name('poultry.')->group(function() {
    Route::resource('farms', PoultryFarmController::class);
    Route::resource('batches', PoultryBatchController::class);
    // ... other poultry routes
});
```

**Shared Routes:** `routes/web.php`
```php
Route::resource('employees', EmployeeController::class);
Route::resource('chart-of-accounts', ChartOfAccountController::class);
Route::resource('journals', JournalController::class);
```

---

## 6. Database Integration

### 6.1 Source System Tracking

The `journal_entries` table includes a `source_system` column to track which system originated each financial transaction:

```sql
CREATE TABLE journal_entries (
    id BIGINT PRIMARY KEY,
    journal_id BIGINT,
    account_id BIGINT,
    debit DECIMAL(15,2),
    credit DECIMAL(15,2),
    source_system ENUM('dairy', 'poultry', 'shared'),  -- NEW
    source_id BIGINT,  -- Reference to source record
    created_at TIMESTAMP
);
```

### 6.2 Shared Tables

**Employees**
```sql
employees (
    id, name, email, phone, position, department,
    salary, hire_date, status, ...
)
```

**Chart of Accounts**
```sql
chart_of_accounts (
    id, account_code, account_name, account_type,
    parent_id, ...
)

-- Account Code Structure:
-- 4110: Dairy Milk Sales
-- 4120: Dairy Livestock Sales
-- 4210: Poultry Egg Sales
-- 4220: Poultry Bird Sales
```

**Assets**
```sql
assets (
    id, asset_name, asset_type, purchase_date,
    purchase_cost, current_value, ...
)
```

### 6 3 System-Specific Tables

**Dairy Tables:**
- cows
- milk_records
- health_records (dairy)
- vaccinations
- inseminations
- calvings
- feeds (dairy)

**Poultry Tables:**
- poultry_farms
- poultry_houses
- poultry_batches
- egg_collections
- poultry_health_records
- poultry_feeds
- poultry_inventory

---

## 7. Financial System Integration

### 7.1 Unified Chart of Accounts

```
4000 - REVENUE
  4100 - Dairy Revenue
    4110 - Milk Sales
    4120 - Livestock Sales
  4200 - Poultry Revenue
    4210 - Egg Sales
    4220 - Bird Sales (Broilers/Culled Layers)

5000 - COST OF GOODS SOLD
  5100 - Dairy COGS
    5110 - Dairy Feed Costs
    5120 - Dairy Labor Costs
  5200 - Poultry COGS
    5210 - Poultry Feed Costs
    5220 - Poultry Labor Costs

6000 - OPERATING EXPENSES
  6100 - Shared Operating Expenses
    6110 - Utilities
    6120 - Repairs & Maintenance
    6130 - Transportation
```

### 7.2 Automatic GL Posting

**Dairy Events → GL**
```php
// When milk is sold
Event: MilkSaleCreated
Listener: PostMilkSaleToGL
  Dr. Cash/Accounts Receivable
  Cr. Milk Sales Revenue (4110)
```

**Poultry Events → GL**
```php
// When eggs are sold (Invoice created)
Event: InvoiceCreated
Listener: PostInvoiceToGL
  Dr. Accounts Receivable
  Cr. Egg Sales Revenue (4210)

// When payment received
Event: PaymentRecorded
Listener: PostPaymentToGL
  Dr. Cash
  Cr. Accounts Receivable
```

### 7.3 Cost Accounting Integration

**File:** `app/Services/CostAccountingService.php`

```php
class CostAccountingService
{
    public function recordBatchCost($batchId, $costData)
    {
        // Record cost in batch_costs table
        $cost = BatchCost::create([
            'batch_id' => $batchId,
            'cost_category' => $costData['category'],
            'amount' => $costData['amount'],
            'date' => $costData['date'],
        ]);
        
        // Post to General Ledger
        event(new BatchCostRecorded($cost));
        
        return $cost;
    }
}
```

**Listener:** `app/Listeners/PostBatchCostsToGL.php`

```php
public function handle(BatchCostRecorded $event)
{
    $cost = $event->cost;
    $account = $this->getCostAccount($cost->cost_category);
    
    // Post to GL
    $this->accountingService->postJournalEntry([
        'date' => $cost->date,
        'description' => "Batch Cost: {$cost->cost_category}",
        'entries' => [
            [
                'account_code' => $account->account_code,
                'debit' => $cost->amount,
                'source_system' => 'poultry',
                'source_id' => $cost->id,
            ],
            [
                'account_code' => '2110', // Accounts Payable
                'credit' => $cost->amount,
            ],
        ],
    ]);
}
```

---

## 8. Role-Based Access Control

### 8.1 User Roles

```php
1. SUPER_ADMIN / MAIN_ADMIN
   - Full access to both systems
   - Financial management
   - User management
   - System configuration
   
2. ADMIN
   - Access to both systems
   - Limited financial access
   - Cannot manage users
   
3. DAIRY_MANAGER
   - Full access to dairy operations
   - Read-only financial access
   - Employee management (dairy staff)
   
4. POULTRY_MANAGER
   - Full access to poultry operations
   - Read-only financial access
   - Employee management (poultry staff)
   
5. ACCOUNTANT
   - Full financial access
   - Read-only operational access (both systems)
   - Report generation
   
6. VETERINARIAN
   - Health management (both systems)
   - Read-only breeding/production data
   
7. FARM_WORKER
   - Limited access to specific modules
   - Data entry only
```

### 8.2 Permission Structure

**File:** `database/seeders/RolesAndPermissionsSeeder.php`

```php
// Dairy Permissions
'view-dairy-operations'
'manage-dairy-cattle'
'record-milk-production'
'manage-dairy-health'
'manage-dairy-breeding'

// Poultry Permissions
'view-poultry-operations'
'manage-poultry-farms'
'manage-poultry-batches'
'record-egg-production'
'manage-poultry-health'

// Financial Permissions
'view-financials'
'manage-financials'
'approve-transactions'
'generate-financial-reports'

// Shared Permissions
'manage-employees'
'manage-assets'
'view-reports'
'generate-reports'

// System Permissions
'manage-users'
'manage-roles'
'system-configuration'
```

### 8.3 Middleware Implementation

**File:** `app/Http/Middleware/CheckModuleAccess.php`

```php
public function handle($request, Closure $next, $module)
{
    $user = auth()->user();
    
    switch($module) {
        case 'dairy':
            if (!$user->can('view-dairy-operations')) {
                abort(403, 'Unauthorized access to Dairy module');
            }
            break;
            
        case 'poultry':
            if (!$user->can('view-poultry-operations')) {
                abort(403, 'Unauthorized access to Poultry module');
            }
            break;
            
        case 'financials':
            if (!$user->can('view-financials')) {
                abort(403, 'Unauthorized access to Financial module');
            }
            break;
    }
    
    return $next($request);
}
```

###
