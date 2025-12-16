# Dairy and Poultry Farm Management System Integration Documentation

## Executive Summary

This document provides comprehensive documentation on how the Dairy Farm Management System and Poultry Farm Management System (PFMS) are integrated into a unified platform, allowing administrators to manage both operations from a single dashboard with a unified sidebar navigation.

**Document Version**: 1.0  
**Last Updated**: November 13, 2025  
**System Version**: Integrated Farm Management v1.0

---

## Table of Contents

1. [Integration Overview](#integration-overview)
2. [System Architecture](#system-architecture)
3. [Unified Admin Dashboard](#unified-admin-dashboard)
4. [Integrated Sidebar Navigation](#integrated-sidebar-navigation)
5. [Role-Based Access Control](#role-based-access-control)
6. [Financial System Integration](#financial-system-integration)
7. [Shared Resource Management](#shared-resource-management)
8. [Cross-System Reporting](#cross-system-reporting)
9. [Data Flow and Synchronization](#data-flow-and-synchronization)
10. [User Experience Guidelines](#user-experience-guidelines)

---

## 1. Integration Overview

### 1.1 Purpose

The integration of Dairy and Poultry management systems provides:

- **Unified Management**: Single point of control for all farm operations
- **Consolidated Reporting**: Combined financial and operational metrics
- **Resource Optimization**: Shared management of employees, vehicles, and assets
- **Comprehensive Analytics**: Cross-system insights and comparisons
- **Efficient Administration**: Reduced complexity and improved oversight

### 1.2 Integration Scope

| Component | Integration Level | Status |
|-----------|------------------|--------|
| Dashboard | Fully Integrated | ✅ Complete |
| Sidebar Navigation | Fully Integrated | ✅ Complete |
| Financial System | Fully Integrated | ✅ Complete |
| User Management | Fully Integrated | ✅ Complete |
| Reporting System | Fully Integrated | ✅ Complete |
| Employee Management | Shared Resource | ✅ Complete |
| Asset Management | Shared Resource | ✅ Complete |
| Vehicle Management | Shared Resource | ✅ Complete |

### 1.3 Key Benefits

1. **Single Sign-On**: One login for both systems
2. **Unified Interface**: Consistent user experience across modules
3. **Cross-System Analytics**: Compare dairy vs poultry performance
4. **Shared Resources**: Efficient utilization of employees and assets
5. **Consolidated Accounting**: Single general ledger with department separation
6. **Real-Time Alerts**: Centralized notification system for both operations

---

## 2. System Architecture

### 2.1 High-Level Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                    INTEGRATED ADMIN DASHBOARD                    │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │   Unified Dashboard (DashboardController)                 │  │
│  │   - Combined Statistics                                   │  │
│  │   - Cross-System Alerts                                   │  │
│  │   - Financial Summary                                     │  │
│  └──────────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────────┘
                              │
            ┌─────────────────┴─────────────────┐
            │                                   │
┌───────────▼──────────┐           ┌───────────▼──────────┐
│   DAIRY SYSTEM       │           │  POULTRY SYSTEM      │
│                      │           │                      │
│  - Cows              │           │  - Batches           │
│  - Milk Records      │           │  - Egg Collections   │
│  - Health Records    │           │  - Houses            │
│  - Insemination      │           │  - Feed Issuance     │
│  - Calving           │           │  - Sales             │
└──────────┬───────────┘           └───────────┬──────────┘
           │                                   │
           └──────────┬────────────────────────┘
                      │
          ┌───────────▼───────────┐
          │  SHARED RESOURCES     │
          │                       │
          │  - Employees          │
          │  - Vehicles           │
          │  - Assets             │
          │  - General Ledger     │
          │  - Chart of Accounts  │
          └───────────────────────┘
```

### 2.2 Database Architecture

#### 2.2.1 System Separation Strategy

**Approach**: Logical Separation with Physical Sharing

- **Database**: Single MySQL database
- **Tables**: Prefixed and separated by system
  - Dairy tables: `cows`, `milk_records`, `health_records`, etc.
  - Poultry tables: `poultry_farms`, `poultry_batches`, `egg_collections`, etc.
  - Shared tables: `employees`, `vehicles`, `assets`, `chart_of_accounts`, `journals`

#### 2.2.2 Key Database Tables

**Dairy System Tables** (26 tables):
- Core: `cows`, `cow_groups`, `milk_records`
- Health: `health_records`, `vaccinations`, `disease_treatments`
- Breeding: `inseminations`, `calvings`, `pregnancy_checks`
- Management: `feeding_records`, `weighing_records`, `milk_quality_tests`

**Poultry System Tables** (31 tables):
- Core: `poultry_farms`, `poultry_batches`, `poultry_houses`
- Production: `egg_collections`, `bird_sales`, `daily_production_records`
- Health: `poultry_health_records`, `mortality_records`, `vaccination_schedules`
- Financial: `poultry_invoices`, `poultry_payments`, `batch_costs`

**Shared System Tables** (15+ tables):
- HR: `employees`, `employee_attendance`, `employee_payroll`, `employee_tasks`
- Assets: `assets`, `asset_categories`, `asset_maintenance`, `vehicles`
- Finance: `chart_of_accounts`, `journals`, `journal_entries`, `budgets`
- Admin: `users`, `roles`, `permissions`, `activity_logs`

### 2.3 Application Layer Architecture

```php
// Controller Structure
app/Http/Controllers/
├── DashboardController.php         // Unified admin dashboard
├── Dairy/                          // Dairy-specific controllers
│   ├── CowController.php
│   ├── MilkRecordController.php
│   └── ...
├── Poultry/                        // Poultry-specific controllers
│   ├── BatchController.php
│   ├── EggCollectionController.php
│   └── ...
└── Shared/                         // Shared resource controllers
    ├── EmployeeController.php
    ├── VehicleController.php
    └── AssetController.php
```

### 2.4 Frontend Architecture

```
resources/views/
├── layouts/
│   ├── app.blade.php              // Main layout (AdminLTE)
│   └── modern-admin.blade.php     // Modern unified layout
├── dashboard/
│   ├── modern-integrated-admin.blade.php  // Unified admin dashboard
│   ├── farm_manager.blade.php
│   └── ...
├── dairy/                         // Dairy module views
│   ├── cows/
│   ├── milk-records/
│   └── ...
├── poultry/                       // Poultry module views
│   ├── batches/
│   ├── egg-collections/
│   └── ...
└── shared/                        // Shared resource views
    ├── employees/
    ├── vehicles/
    └── assets/
```

---

## 3. Unified Admin Dashboard

### 3.1 Dashboard Overview

The unified admin dashboard (`resources/views/dashboard/modern-integrated-admin.blade.php`) provides:

**Location**: `/dashboard` (when logged in as admin)  
**Controller**: `DashboardController@adminDashboard()`  
**Layout**: `layouts/modern-admin.blade.php`

### 3.2 Dashboard Components

#### 3.2.1 Statistics Cards (Top Row)

```
┌──────────────────────────────────────────────────────────────┐
│ 📦 Total Farms  │ 📊 Active Batches │ 🥚 Eggs Today │ 🐄 Dairy Cows │
│      24         │        18          │    12,450     │      156       │
│ Poultry Ops     │  45,000 Birds     │ Production    │  4,500L Today  │
└──────────────────────────────────────────────────────────────┘
```

**Data Sources**:
- **Total Farms**: `PoultryFarm::count()`
- **Active Batches**: `PoultryBatch::where('status', 'active')->count()`
- **Eggs Today**: `EggCollection::whereDate('collection_date', today())->sum('total_eggs_collected')`
- **Dairy Cows**: `Cow::where('status', 'active')->count()`

#### 3.2.2 Financial Overview Section

```
┌───────────────────────────────────────────────────────────┐
│               FINANCIAL OVERVIEW - CURRENT MONTH           │
├───────────────┬──────────────────┬────────────────────────┤
│ Dairy Revenue │ Poultry Revenue  │ Net Profit             │
│ KSh 2,450,000 │ KSh 3,890,000    │ KSh 1,240,000         │
├───────────────┴──────────────────┴────────────────────────┤
│ Total Revenue: KSh 6,340,000                              │
│ Total Expenses: KSh 5,100,000                             │
│ Profit Margin: 19.6%                                      │
└───────────────────────────────────────────────────────────┘
```

**Calculation Methods**:

```php
// Dairy Revenue
private function getDairyRevenue()
{
    return DB::table('journal_entries')
        ->join('chart_of_accounts', 'journal_entries.account_id', '=', 'chart_of_accounts.id')
        ->where('journal_entries.source_system', 'dairy')
        ->whereIn('chart_of_accounts.account_code', ['4110', '4120']) // Milk & Livestock
        ->whereMonth('journal_entries.created_at', Carbon::now()->month)
        ->sum('journal_entries.credit');
}

// Poultry Revenue
private function getPoultryRevenue()
{
    return DB::table('journal_entries')
        ->join('chart_of_accounts', 'journal_entries.account_id', '=', 'chart_of_accounts.id')
        ->where('journal_entries.source_system', 'poultry')
        ->whereIn('chart_of_accounts.account_code', ['4210', '4220']) // Egg & Bird sales
        ->whereMonth('journal_entries.created_at', Carbon::now()->month)
        ->sum('journal_entries.credit');
}
```

#### 3.2.3 Production Trends Chart

Displays 7-day production trends for both systems:

```javascript
// Chart Configuration
datasets: [
    {
        label: 'Egg Production',
        data: [...],  // Daily egg count
        borderColor: '#667eea',
        backgroundColor: 'rgba(102, 126, 234, 0.1)'
    },
    {
        label: 'Milk Production (L)',
        data: [...],  // Daily milk liters
        borderColor: '#48bb78',
        backgroundColor: 'rgba(72, 187, 120, 0.1)'
    }
]
```

#### 3.2.4 System Alerts Panel

**Alert Types and Sources**:

1. **Dairy Alerts**:
   - Low Feed Stock: `Feed::whereRaw('current_quantity < minimum_quantity')`
   - Active Health Issues: `HealthRecord::where('status', 'active')`
   - Upcoming Vaccinations: `Vaccination::whereBetween('next_vaccination_date', [today(), today()->addDays(3)])`

2. **Poultry Alerts**:
   - Low Feed Stock: `PoultryFeed::where('current_stock', '<', DB::raw('reorder_level'))`
   - Active Health Issues: `PoultryHealthRecord::where('resolution_status', 'ongoing')`
   - High Mortality: `PoultryBatch::where('mortality_rate', '>', 5)`
   - Production Drops: Compares today's egg production with yesterday

**Alert Display Format**:

```php
$alerts = [
    [
        'type' => 'warning',      // Bootstrap alert type
        'system' => 'dairy',       // System identifier
        'message' => '3 feed items below minimum stock level',
        'icon' => 'fa-exclamation-triangle',
        'link' => url('/feeds')
    ]
];
```

#### 3.2.5 Employee & Asset Status

**Employee Metrics**:
- Total Employees: `Employee::count()`
- Present Today: `EmployeeAttendance::whereDate('attendance_date', today())->where('status', 'present')->count()`

**Asset Metrics**:
- Total Vehicles: `Vehicle::count()`
- Active Vehicles: `Vehicle::where('is_active', true)->count()`

#### 3.2.6 Recent Activity Feed

Displays recent actions across both systems:

```php
// Mock data structure (to be replaced with actual activity log)
[
    [
        'action' => 'Egg Collection',
        'system' => 'Poultry',
        'details' => 'Batch #P2024-001: 1,250 eggs collected',
        'time' => '2 hours ago'
    ],
    [
        'action' => 'Milk Production',
        'system' => 'Dairy',
        'details' => 'Morning session: 450L recorded',
        'time' => '3 hours ago'
    ]
]
```

### 3.3 Dashboard Data Flow

```
┌──────────────────┐
│  User accesses   │
│   /dashboard     │
└────────┬─────────┘
         │
         ▼
┌─────────────────────────────┐
│ DashboardController::index()│
│  - Checks user role         │
│  - Calls adminDashboard()   │
└────────┬────────────────────┘
         │
         ▼
┌─────────────────────────────────────┐
│ adminDashboard() method             │
│  1. Fetch dairy stats               │
│  2. Fetch poultry stats             │
│  3. Fetch shared resource stats     │
│  4. Calculate financial summary     │
│  5. Get cross-system alerts         │
│  6. Prepare chart data              │
└────────┬────────────────────────────┘
         │
         ▼
┌───────────────────────────────────────┐
│ Render View                           │
│  dashboard/modern-integrated-admin    │
│  with $data array                     │
└───────────────────────────────────────┘
```

---

## 4. Integrated Sidebar Navigation

### 4.1 Sidebar Structure

The integrated sidebar (`config/adminlte.php`) provides unified navigation for both systems:

```
┌─────────────────────────────────────┐
│  🏠 Dashboard                        │
├─────────────────────────────────────┤
│  🐄 DAIRY MANAGEMENT               ▼│
│    • Cow Management                 │
│    • Milk Records                   │
│    • Health Records                 │
│    • Breeding                       │
│    • Reports                        │
├─────────────────────────────────────┤
│  🐔 POULTRY MANAGEMENT             ▼│
│    • Farms & Houses                 │
│    • Batches                        │
│    • Egg Collections                │
│    • Bird Sales                     │
│    • Health Records                 │
│    • Financial                      │
│    • Reports & Analytics            │
├─────────────────────────────────────┤
│  👥 SHARED RESOURCES               ▼│
│    • Employees                      │
│    • Vehicles                       │
│    • Assets                         │
├─────────────────────────────────────┤
│  💰 ACCOUNTING                     ▼│
│    • Chart of Accounts              │
│    • Journals                       │
│    • Reports                        │
│    • Budgets                        │
└─────────────────────────────────────┘
```

### 4.2 Sidebar Configuration

**File**: `config/adminlte.php`

#### 4.2.1 Main Sections

```php
'menu' => [
    // Dashboard (Always visible)
    [
        'text' => 'Dashboard',
        'route' => 'dashboard',
        'icon' => 'fas fa-home',
    ],
    
    // Dairy Management Section
    [
        'text' => 'Dairy Management',
        'icon' => 'fas fa-cow',
        'can' => 'view-dairy',
        'submenu' => [
            // Dairy submenu items...
        ]
    ],
    
    // Poultry Management Section
    [
        'text' => 'Poultry Management',
        'icon' => 'fas fa-drumstick-bite',
        'can' => 'view-poultry',
        'submenu' => [
            // Poultry submenu items...
        ]
    ],
    
    // Shared Resources Section
    [
        'text' => 'Shared Resources',
        'icon' => 'fas fa-users-cog',
        'can' => 'manage-resources',
        'submenu' => [
            // Shared resources submenu...
        ]
    ],
    
    // Financial Section
    [
        'text' => 'Accounting',
        'icon' => 'fas fa-calculator',
        'can' => 'view-accounting',
        'submenu' => [
            // Accounting submenu...
        ]
    ]
]
```

#### 4.2.2 Dairy Submenu Items

```php
[
    'text' => 'Dairy Management',
    'icon' => 'fas fa-cow',
    'can' => 'view-dairy',
    'submenu' => [
        [
            'text' => 'Cow Management',
            'icon' => 'fas fa-cow',
            'submenu' => [
                ['text' => 'All Cows', 'route' => 'cows.index'],
                ['text' => 'Add New Cow', 'route' => 'cows.create'],
                ['text' => 'Cow Groups', 'route' => 'cow-groups.index'],
            ]
        ],
        [
            'text' => 'Milk Records',
            'icon' => 'fas fa-glass-whiskey',
            'submenu' => [
                ['text' => 'All Records', 'route' => 'milk-records.index'],
                ['text' => 'Add Record', 'route' => 'milk-records.create'],
                ['text' => 'Milk Quality', 'route' => 'milk-quality.index'],
            ]
        ],
        [
            'text' => 'Health Management',
            'icon' => 'fas fa-heartbeat',
            'submenu' => [
                ['text' => 'Health Records', 'route' => 'health-records.index'],
                ['text' => 'Vaccinations', 'route' => 'vaccinations.index'],
                ['text' => 'Treatments', 'route' => 'treatments.index'],
            ]
        ],
        [
            'text' => 'Breeding',
            'icon' => 'fas fa-baby-carriage',
            'submenu' => [
                ['text' => 'Inseminations', 'route' => 'inseminations.index'],
                ['text' => 'Calvings', 'route' => 'calvings.index'],
                ['text' => 'Pregnancy Checks', 'route' => 'pregnancy-checks.index'],
            ]
        ],
        ['text' => 'Feeding Records', 'route' => 'feeding-records.index', 'icon' => 'fas fa-seedling'],
        [
            'text' => 'Reports',
            'icon' => 'fas fa-chart-bar',
            'submenu' => [
                ['text' => 'Production Report', 'route' => 'dairy.reports.production'],
                ['text' => 'Health Report', 'route' => 'dairy.reports.health'],
                ['text' => 'Breeding Report', 'route' => 'dairy.reports.breeding'],
            ]
        ]
    ]
]
```

#### 4.2.3 Poultry Submenu Items

```php
[
    'text' => 'Poultry Management',
    'icon' => 'fas fa-drumstick-bite',
    'can' => 'view-poultry',
    'submenu' => [
        [
            'text' => 'Farms & Houses',
            'icon' => 'fas fa-warehouse',
            'submenu' => [
                ['text' => 'Farms', 'route' => 'poultry.farms.index'],
                ['text' => 'Houses', 'route' => 'poultry.houses.index'],
                ['text' => 'Add Farm', 'route' => 'poultry.farms.create'],
            ]
        ],
        [
            'text' => 'Batch Management',
            'icon' => 'fas fa-layer-group',
            'submenu' => [
                ['text' => 'All Batches', 'route' => 'poultry.batches.index'],
                ['text' => 'Add Batch', 'route' => 'poultry.batches.create'],
                ['text' => 'Batch Dashboard', 'route' => 'poultry.batches.dashboard'],
            ]
        ],
        [
            'text' => 'Production',
            'icon' => 'fas fa-egg',
            'submenu' => [
                ['text' => 'Egg Collections', 'route' => 'poultry.egg-collections.index'],
                ['text' => 'Bird Sales', 'route' => 'poultry.bird-sales.index'],
                ['text' => 'Daily Records', 'route' => 'poultry.daily-records.index'],
            ]
        ],
        [
            'text' => 'Health Management',
            'icon' => 'fas fa-notes-medical',
            'submenu' => [
                ['text' => 'Health Records', 'route' => 'poultry.health-records.index'],
                ['text' => 'Mortality Records', 'route' => 'poultry.mortality.index'],
                ['text' => 'Vaccination Schedule', 'route' => 'poultry.vaccinations.index'],
            ]
        ],
        [
            'text' => 'Financial',
            'icon' => 'fas fa-dollar-sign',
            'submenu' => [
                ['text' => 'Invoices', 'route' => 'poultry.invoices.index'],
                ['text' => 'Payments', 'route' => 'poultry.payments.index'],
                ['text' => 'Batch Costs', 'route' => 'poultry.batch-costs.index'],
                ['text' => 'Profitability', 'route' => 'poultry.profitability.index'],
            ]
        ],
        [
            'text' => 'Inventory',
            'icon' => 'fas fa-boxes',
            'submenu' => [
                ['text' => 'Feed Inventory', 'route' => 'poultry.feeds.index'],
                ['text' => 'Feed Issuance', 'route' => 'poultry.feed-issuances.index'],
                ['text' => 'Medication', 'route' => 'poultry.medication.index'],
            ]
        ],
        [
            'text' => 'Analytics',
            'icon' => 'fas fa-chart-line',
            'submenu' => [
                ['text' => 'Production Analytics', 'route' => 'poultry.analytics.production.index'],
                ['text' => 'Financial Analytics', 'route' => 'poultry.analytics.financial.index'],
                ['text' => 'Comparative Analysis', 'route' => 'poultry.analytics.comparative.index'],
            ]
        ],
        [
            'text' => 'Reports',
            'icon' => 'fas fa-file-alt',
            'submenu' => [
                ['text' => 'Cost Reports', 'route' => 'poultry.reports.costs.index'],
                ['text' => 'Report Builder', 'route' => 'poultry.reports.builder.index'],
                ['text' => 'Export Data', 'route' => 'poultry.reports.export'],
            ]
        ]
    ]
]
```

#### 4.2.4 Shared Resources Submenu

```php
[
    'text' => 'Shared Resources',
    'icon' => 'fas fa-users-cog',
    'can' => 'manage-resources',
    'submenu' => [
        [
            'text' => 'Employee Management',
            'icon' => 'fas fa-users',
            'submenu' => [
                ['text' => 'All Employees', 'route' => 'employees.index'],
                ['text' => 'Add Employee', 'route' => 'employees.create'],
                ['text' => 'Attendance', 'route' => 'employee-attendance.index'],
                ['text' => 'Payroll', 'route' => 'employee-payroll.index'],
                ['text' => 'Tasks', 'route' => 'employee-tasks.index'],
            ]
        ],
        [
            'text' => 'Vehicle Management',
            'icon' => 'fas fa-truck',
            'submenu' => [
                ['text' => 'All Vehicles', 'route' => 'vehicles.index'],
                ['text' => 'Add Vehicle', 'route' => 'vehicles.create'],
                ['text' => 'Maintenance', 'route' => 'vehicle-maintenance.index'],
                ['text' => 'Fuel Records', 'route' => 'vehicle-fuel.index'],
            ]
        ],
        [
            'text' => 'Asset Management',
            'icon' => 'fas fa-box',
            'submenu' => [
                ['text' => 'All Assets', 'route' => 'assets.index'],
                ['text' => 'Add Asset', 'route' => 'assets.create'],
                ['text' => 'Depreciation', 'route' => 'asset-depreciation.index'],
                ['text' => 'Maintenance', 'route' => 'asset-maintenance.index'],
            ]
        ]
    ]
]
```

### 4.3 Permission-Based Access

Each menu item can have permission restrictions:

```php
// Admin sees everything
if (user()->role === 'admin') {
    // All menu items visible
}

// Farm Manager sees dairy and poultry management
if (user()->role === 'farm_manager') {
    // Show: Dairy, Poultry, Shared Resources
    // Hide: Some accounting functions
}

// Veterinarian sees health-related items
if (user()->role === 'veterinarian') {
    // Show: Health records across both systems
    // Hide: Financial details
}

// Milker sees dairy production only
if (user()->role === 'milker') {
    // Show: Dairy production, milk records
    // Hide: Poultry, financial
}
```

**Implementation in config/adminlte.php**:

```php
[
    'text' => 'Chart of Accounts',
    'route' => 'chart-of-accounts.index',
    'icon' => 'fas fa-list',
    'can' => 'view-accounting',  // Permission gate
]
```

---

## 5. Role-Based Access Control

### 5.1 User Roles

| Role | Access Level | Dairy Access | Poultry Access | Financial Access |
|------|-------------|--------------|----------------|------------------|
| **Admin** | Full | ✅ Full | ✅ Full | ✅ Full |
| **Farm Manager** | Management | ✅ Full | ✅ Full | ⚠️ View Only |
| **Veterinarian** | Health | ✅ Health Only | ✅ Health Only | ❌ No |
| **Milker** | Production | ✅ Milk Production | ❌ No | ❌ No |
| **Poultry Worker** | Production | ❌ No | ✅ Production Only | ❌ No |
| **Accountant** | Financial | ⚠️ Reports | ⚠️ Reports | ✅ Full |

### 5.2 Permission Gates

**File**: `app/Providers/AuthServiceProvider.php`

```php
public function boot()
{
    $this->registerPolicies();

    // Dairy Permissions
    Gate::define('view-dairy', function ($user) {
        return in_array($user->role, ['admin', 'farm_manager', 'veterinarian', 'milker']);
    });

    Gate::define('manage-dairy', function ($user) {
        return in_array($user->role, ['admin', 'farm_manager']);
    });

    // Poultry Permissions
    Gate::define('view-poultry', function ($user) {
        return in_array($user->role, ['admin', 'farm_manager', 'poultry_worker', 'veterinarian']);
    });

    Gate::define('manage-poultry', function ($user) {
        return in_array($user->role, ['admin', 'farm_manager']);
    });

    // Financial Permissions
    Gate::define('view-accounting', function ($user) {
        return in_array($user->role, ['admin', 'accountant', 'farm_manager']);
    });

    Gate::define('manage-accounting', function ($user) {
        return in_array($user->role, ['admin', 'accountant']);
    });

    // Shared Resources
    Gate::define('manage-resources', function ($user) {
        return in_array($user->role, ['admin', 'farm_manager']);
    });
}
```

### 5.3 Middleware Implementation

**Route Protection**:

```php
// routes/web.php
Route::middleware(['auth', 'can:view-dairy'])->group(function () {
    Route::resource('cows', CowController::class);
    Route::resource('milk-records', MilkRecordController::class);
});

Route::middleware(['auth', 'can:view-poultry'])->prefix('poultry')->group(function () {
    Route::resource('
