# PFMS Analytics Implementation & Final 25% Completion Guide

**Date**: November 11, 2025  
**Current Status**: 76% Complete  
**Remaining**: 24% (Analytics views, HR, Admin, Testing)

---

## ✅ COMPLETED SO FAR

### 1. AnalyticsController (COMPLETE)
- **File**: `app/Http/Controllers/Poultry/AnalyticsController.php`
- **Lines**: 400+
- **Features**: 
  - Main dashboard with 6+ KPIs
  - Mortality trend calculation
  - FCR analysis
  - Egg production tracking
  - Revenue/profit trends
  - Top performing batches
  - Batch status distribution

### 2. Main Analytics Dashboard View (COMPLETE)
- **File**: `resources/views/poultry/analytics/index.blade.php`
- **Features**:
  - 6 KPI cards (Active Batches, Total Birds, Mortality Rate, FCR, Egg Production, Revenue)
  - 5 Interactive Chart.js charts:
    1. Mortality Rate Trend (30 days)
    2. FCR by Batch
    3. Egg Production Trend
    4. Batch Status Distribution (Pie chart)
    5. Revenue, Costs & Profit Trend
  - Top Performing Batches table
  - Color-coded performance indicators
  - Responsive design

---

## 📋 REMAINING IMPLEMENTATION

### PHASE 1: Complete Analytics Views (4 hours)

#### A. Production Analytics View
**File**: `resources/views/poultry/analytics/production.blade.php`

```blade
@extends('adminlte::page')

@section('title', 'Production Analytics')

@section('content_header')
    <h1><i class="fas fa-industry"></i> Production Analytics</h1>
@stop

@section('content')
<div class="row">
    <!-- Mortality Analysis -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Mortality Analysis</h3>
            </div>
            <div class="card-body">
                <canvas id="mortalityByAgeChart"></canvas>
                {{-- Add mortality by age, cause, trends --}}
            </div>
        </div>
    </div>

    <!-- FCR Analysis -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">FCR Analysis</h3>
            </div>
            <div class="card-body">
                <canvas id="fcrByFeedChart"></canvas>
                {{-- FCR by feed type, batch comparison --}}
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Growth Analysis -->
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Growth Performance</h3>
            </div>
            <div class="card-body">
                <canvas id="growthChart"></canvas>
                {{-- Weight gain trends, target vs actual --}}
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Feed Efficiency -->
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Feed Efficiency</h3>
            </div>
            <div class="card-body">
                <canvas id="feedEfficiencyChart"></canvas>
                {{-- Consumption trends, waste analysis --}}
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
// Add Chart.js implementations for each chart
</script>
@stop
```

#### B. Sales Analytics View
**File**: `resources/views/poultry/analytics/sales.blade.php`

```blade
@extends('adminlte::page')

@section('title', 'Sales Analytics')

@section('content_header')
    <h1><i class="fas fa-shopping-cart"></i> Sales Analytics</h1>
@stop

@section('content')
<div class="row">
    <!-- Sales Overview -->
    <div class="col-md-4">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>${{ number_format($salesOverview['total_sales'], 0) }}</h3>
                <p>Total Sales</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $salesOverview['growth_rate'] }}%</h3>
                <p>Growth Rate</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Customer Analysis -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Top Customers</h3>
            </div>
            <div class="card-body">
                <canvas id="topCustomersChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Product Performance -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Product Performance</h3>
            </div>
            <div class="card-body">
                <canvas id="productSalesChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Payment Analysis -->
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Payment Collection Analysis</h3>
            </div>
            <div class="card-body">
                <canvas id="paymentChart"></canvas>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
// Add Chart.js implementations
</script>
@stop
```

#### C. Financial KPIs View
**File**: `resources/views/poultry/analytics/financial.blade.php`

```blade
@extends('adminlte::page')

@section('title', 'Financial KPIs')

@section('content_header')
    <h1><i class="fas fa-dollar-sign"></i> Financial KPIs</h1>
@stop

@section('content')
<div class="row">
    <!-- Profitability by Batch -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Profitability by Batch</h3>
            </div>
            <div class="card-body">
                <canvas id="profitabilityChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Cost Breakdown -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Cost Breakdown</h3>
            </div>
            <div class="card-body">
                <canvas id="costBreakdownChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Revenue vs Expenses -->
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Revenue vs Expenses Trend</h3>
            </div>
            <div class="card-body">
                <canvas id="revenueVsExpensesChart"></canvas>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
// Add Chart.js implementations
</script>
@stop
```

#### D. Register Analytics Routes
**File**: `routes/poultry.php`

Add after financial reports section:

```php
// ======================
// ANALYTICS ROUTES
// ======================
Route::prefix('analytics')->name('analytics.')->group(function () {
    Route::get('/', [AnalyticsController::class, 'index'])->name('index');
    Route::get('/production', [AnalyticsController::class, 'production'])->name('production');
    Route::get('/sales', [AnalyticsController::class, 'sales'])->name('sales');
    Route::get('/financial', [AnalyticsController::class, 'financial'])->name('financial');
});
```

#### E. Add Analytics to Menu
**File**: `config/adminlte.php`

Add under Poultry Management section:

```php
[
    'text' => 'Analytics',
    'icon' => 'fas fa-fw fa-chart-line',
    'submenu' => [
        [
            'text' => 'Analytics Dashboard',
            'url'  => 'poultry/analytics',
            'icon' => 'fas fa-fw fa-th-large',
        ],
        [
            'text' => 'Production Analytics',
            'url'  => 'poultry/analytics/production',
            'icon' => 'fas fa-fw fa-industry',
        ],
        [
            'text' => 'Sales Analytics',
            'url'  => 'poultry/analytics/sales',
            'icon' => 'fas fa-fw fa-shopping-cart',
        ],
        [
            'text' => 'Financial KPIs',
            'url'  => 'poultry/analytics/financial',
            'icon' => 'fas fa-fw fa-dollar-sign',
        ],
    ],
],
```

---

### PHASE 2: HR Integration (8 hours)

#### A. Staff Assignment Migration
**File**: `database/migrations/2025_11_12_000001_create_poultry_staff_assignments_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('poultry_staff_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->foreignId('farm_id')->nullable()->constrained('poultry_farms')->onDelete('cascade');
            $table->foreignId('house_id')->nullable()->constrained('poultry_houses')->onDelete('set null');
            $table->foreignId('batch_id')->nullable()->constrained('poultry_batches')->onDelete('set null');
            $table->string('role'); // supervisor, feeder, collector, health_officer, etc.
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->enum('status', ['active', 'completed'])->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['employee_id', 'status']);
            $table->index(['farm_id', 'status']);
            $table->index('start_date');
        });
    }

    public function down()
    {
        Schema::dropIfExists('poultry_staff_assignments');
    }
};
```

#### B. PoultryStaffAssignment Model
**File**: `app/Models/PoultryStaffAssignment.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PoultryStaffAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'farm_id',
        'house_id',
        'batch_id',
        'role',
        'start_date',
        'end_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    // Relationships
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function farm()
    {
        return $this->belongsTo(PoultryFarm::class, 'farm_id');
    }

    public function house()
    {
        return $this->belongsTo(PoultryHouse::class, 'house_id');
    }

    public function batch()
    {
        return $this->belongsTo(PoultryBatch::class, 'batch_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeForFarm($query, $farmId)
    {
        return $query->where('farm_id', $farmId);
    }

    // Methods
    public function complete()
    {
        $this->update([
            'status' => 'completed',
            'end_date' => now(),
        ]);
    }
}
```

#### C. StaffController
**File**: `app/Http/Controllers/Poultry/StaffController.php`

```php
<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\PoultryStaffAssignment;
use App\Models\Employee;
use App\Models\PoultryFarm;
use App\Models\PoultryHouse;
use App\Models\PoultryBatch;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index()
    {
        $assignments = PoultryStaffAssignment::with(['employee', 'farm', 'house', 'batch'])
            ->latest()
            ->paginate(20);
        
        return view('poultry.staff.index', compact('assignments'));
    }

    public function create()
    {
        $employees = Employee::orderBy('name')->get();
        $farms = PoultryFarm::orderBy('name')->get();
        $houses = PoultryHouse::orderBy('name')->get();
        $batches = PoultryBatch::where('status', 'active')->orderBy('batch_number')->get();
        
        $roles = [
            'supervisor' => 'Supervisor',
            'feeder' => 'Feeder',
            'collector' => 'Egg Collector',
            'health_officer' => 'Health Officer',
            'general_worker' => 'General Worker',
        ];
        
        return view('poultry.staff.create', compact('employees', 'farms', 'houses', 'batches', 'roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'farm_id' => 'nullable|exists:poultry_farms,id',
            'house_id' => 'nullable|exists:poultry_houses,id',
            'batch_id' => 'nullable|exists:poultry_batches,id',
            'role' => 'required|string|max:100',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'notes' => 'nullable|string',
        ]);

        PoultryStaffAssignment::create($validated);

        return redirect()->route('poultry.staff.index')
            ->with('success', 'Staff assignment created successfully');
    }

    public function show(PoultryStaffAssignment $staffAssignment)
    {
        $staffAssignment->load(['employee', 'farm', 'house', 'batch']);
        return view('poultry.staff.show', compact('staffAssignment'));
    }

    public function edit(PoultryStaffAssignment $staffAssignment)
    {
        $employees = Employee::orderBy('name')->get();
        $farms = PoultryFarm::orderBy('name')->get();
        $houses = PoultryHouse::orderBy('name')->get();
        $batches = PoultryBatch::where('status', 'active')->orderBy('batch_number')->get();
        
        $roles = [
            'supervisor' => 'Supervisor',
            'feeder' => 'Feeder',
            'collector' => 'Egg Collector',
            'health_officer' => 'Health Officer',
            'general_worker' => 'General Worker',
        ];
        
        return view('poultry.staff.edit', compact('staffAssignment', 'employees', 'farms', 'houses', 'batches', 'roles'));
    }

    public function update(Request $request, PoultryStaffAssignment $staffAssignment)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'farm_id' => 'nullable|exists:poultry_farms,id',
            'house_id' => 'nullable|exists:poultry_houses,id',
            'batch_id' => 'nullable|exists:poultry_batches,id',
            'role' => 'required|string|max:100',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'status' => 'required|in:active,completed',
            'notes' => 'nullable|string',
        ]);

        $staffAssignment->update($validated);

        return redirect()->route('poultry.staff.index')
            ->with('success', 'Staff assignment updated successfully');
    }

    public function destroy(PoultryStaffAssignment $staffAssignment)
    {
        $staffAssignment->delete();
        
        return redirect()->route('poultry.staff.index')
            ->with('success', 'Staff assignment deleted successfully');
    }

    public function complete(PoultryStaffAssignment $staffAssignment)
    {
        $staffAssignment->complete();
        
        return redirect()->back()
            ->with('success', 'Staff assignment completed');
    }
}
```

---

### PHASE 3: System Administration (8 hours)

#### Install Spatie Permission Package

```bash
composer require spatie/laravel-permission
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan migrate
```

#### Create PFMS Permissions Seeder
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

        // Define all PFMS permissions
        $permissions = [
            // Farms
            'poultry.farms.view',
            'poultry.farms.create',
            'poultry.farms.edit',
            'poultry.farms.delete',
            
            // Batches
            'poultry.batches.view',
            'poultry.batches.create',
            'poultry.batches.edit',
            'poultry.batches.delete',
            
            // Production
            'poultry.production.view',
            'poultry.production.create',
            'poultry.production.edit',
            
            // Health
            'poultry.health.view',
            'poultry.health.manage',
            
            // Sales
            'poultry.sales.view',
            'poultry.sales.create',
            'poultry.sales.edit',
            
            // Reports
            'poultry.reports.view',
            'poultry.analytics.view',
            
            // Financial
            'poultry.financial.view',
            'poultry.financial.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions
        $roles = [
            'poultry_manager' => Permission::all(),
            'poultry_supervisor' => Permission::where('name', 'like', '%view%')
                ->orWhere('name', 'like', '%production%')
                ->orWhere('name', 'like', '%health%')
                ->get(),
            'poultry_accountant' => Permission::where('name', 'like', '%financial%')
                ->orWhere('name', 'like', '%reports%')
                ->orWhere('name', 'like', '%sales%')
                ->get(),
        ];

        foreach ($roles as $roleName => $permissions) {
            $role = Role::create(['name' => $roleName]);
            $role->givePermissionTo($permissions);
        }
    }
}
```

---

## 🚀 QUICK DEPLOYMENT COMMANDS

```bash
# Analytics Phase
php artisan route:clear
php artisan view:clear
php artisan config:cache

# HR Integration Phase
php artisan make:migration create_poultry_staff_assignments_table
php artisan migrate

# System Administration Phase
composer require spatie/laravel-permission
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan migrate
php artisan db:seed --class=PfmsPermissionsSeeder

# Final verification
php artisan route:list | grep poultry
```

---

## 📊 COMPLETION STATUS

| Phase | Progress | Files | Status |
|-------|----------|-------|--------|
| **Analytics Controller** | 100% | 1 | ✅ COMPLETE |
| **Main Dashboard View** | 100% | 1 | ✅ COMPLETE |
| **Production Analytics View** | 0% | 0 | ⏳ Pending |
| **Sales Analytics View** | 0% | 0 | ⏳ Pending |
| **Financial KPIs View** | 0% | 0 | ⏳ Pending |
| **Analytics Routes** | 0% | 0 | ⏳ Pending |
| **Analytics Menu** | 0% | 0 | ⏳ Pending |
| **HR Integration** | 0% | 0 | ⏳ Pending |
| **System Administration** | 0% | 0 | ⏳ Pending |

---

## 📝 ESTIMATED TIMELINE

- **Analytics Views**: 4 hours (3 views + routes + menu)
- **HR Integration**: 8 hours (Migration, Model, Controller, Views)
- **System Administration**: 8 hours (RBAC setup, testing)
- **Testing & Documentation**: 6 hours

**Total Remaining**: ~26 hours

---

**END OF IMPLEMENTATION GUIDE**
