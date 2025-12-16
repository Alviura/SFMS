<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Poultry Management Routes
|--------------------------------------------------------------------------
*/
require __DIR__.'/poultry.php';
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CowController;
use App\Http\Controllers\HealthRecordController;
use App\Http\Controllers\VaccinationController;
use App\Http\Controllers\InseminationController;
use App\Http\Controllers\CalvingController;
use App\Http\Controllers\WeightRecordController;
use App\Http\Controllers\MilkRecordController;
use App\Http\Controllers\MilkStorageController;
use App\Http\Controllers\MilkDispatchController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\FeedingRecordController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeAttendanceController;
use App\Http\Controllers\EmployeeTaskController;
use App\Http\Controllers\EmployeeTrainingController;
use App\Http\Controllers\EmployeePayrollController;
use App\Http\Controllers\MilkSupplierController;
use App\Http\Controllers\MilkCollectionController;
use App\Http\Controllers\SupplierPaymentController;
use App\Http\Controllers\FieldController;
use App\Http\Controllers\CropController;
use App\Http\Controllers\CropPlantingController;
use App\Http\Controllers\FieldActivityController;
use App\Http\Controllers\FieldHarvestController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\MilkTransportationController;
use App\Http\Controllers\VehicleFuelLogController;
use App\Http\Controllers\VehicleMaintenanceLogController;
use App\Http\Controllers\InsuranceProviderController;
use App\Http\Controllers\InsurancePolicyController;
use App\Http\Controllers\InsuranceClaimController;
use App\Http\Controllers\ChartOfAccountController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\LedgerController;
use App\Http\Controllers\FinancialStatementController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AssetCategoryController;
use App\Http\Controllers\MilkProductionTargetController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\HelpCenterController;
use App\Http\Controllers\UserManagementController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// Home route redirect (Laravel Auth default)
Route::get('/home', function () {
    return redirect()->route('dashboard');
})->middleware('auth');

// Authentication Routes
Auth::routes();

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

// Protected Routes
Route::middleware('auth')->group(function () {
    
    // Pending Dashboard (accessible without approval)
    Route::get('/dashboard/pending', function () {
        return view('dashboard.pending');
    })->name('dashboard.pending');
    
    // Dashboard Switcher Route (accessible without approval)
    Route::post('/dashboard/switch', [DashboardController::class, 'switchDashboard'])->name('dashboard.switch');
    
    // Main Dashboard (requires approval)
    Route::middleware('user_approval')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');
        
        // Alternative admin dashboard route
        Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
        
        // Keep other dashboards accessible for reference
        Route::get('/dashboard/admin-legacy', function () {
            return view('dashboard.admin-dashboard');
        })->name('dashboard.admin.legacy');
        
        Route::get('/dashboard/enhanced', function () {
            return view('dashboard.enhanced-admin');
        })->name('dashboard.enhanced');
        
        Route::get('/dashboard/professional', function () {
            return view('dashboard.professional-admin');
        })->name('dashboard.professional');
        
        Route::get('/dashboard/integrated', function () {
            return view('dashboard.integrated');
        })->name('dashboard.integrated');
    });
    
    // Profile Management (accessible without approval)
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/change-password', [ProfileController::class, 'showChangePasswordForm'])->name('profile.change-password');
    Route::post('/profile/change-password', [ProfileController::class, 'changePassword'])->name('profile.update-password');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.update-avatar');

    // Help Center Routes (accessible without approval)
    Route::prefix('help-center')->group(function () {
        Route::get('/', [HelpCenterController::class, 'index'])->name('help-center.index');
        Route::get('/search', [HelpCenterController::class, 'search'])->name('help-center.search');
        Route::get('/quick-help', [HelpCenterController::class, 'quickHelp'])->name('help-center.quick-help');
        Route::post('/contextual-help', [HelpCenterController::class, 'contextualHelp'])->name('help-center.contextual');
        Route::get('/category/{category}', [HelpCenterController::class, 'category'])->name('help-center.category');
        Route::get('/article/{article}', [HelpCenterController::class, 'article'])->name('help-center.article');
        Route::post('/article/{article}/feedback', [HelpCenterController::class, 'feedback'])->name('help-center.feedback');
    });

    // User Management Routes (Main Admin Only - accessible without approval requirement)
    Route::prefix('user-management')->name('user-management.')->group(function () {
        Route::get('/', [UserManagementController::class, 'index'])->name('index');
        Route::get('/create', [UserManagementController::class, 'create'])->name('create');
        Route::post('/', [UserManagementController::class, 'store'])->name('store');
        Route::get('/{user}', [UserManagementController::class, 'show'])->name('show');
        Route::get('/{user}/edit', [UserManagementController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserManagementController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserManagementController::class, 'destroy'])->name('destroy');
        Route::post('/{user}/approve', [UserManagementController::class, 'approve'])->name('approve');
        Route::post('/{user}/reject', [UserManagementController::class, 'reject'])->name('reject');
        Route::post('/{user}/toggle-active', [UserManagementController::class, 'toggleActive'])->name('toggle-active');
        Route::post('/bulk-approve', [UserManagementController::class, 'bulkApprove'])->name('bulk-approve');
        Route::post('/bulk-reject', [UserManagementController::class, 'bulkReject'])->name('bulk-reject');
    });

    // All other routes require approval
    Route::middleware('user_approval')->group(function () {
        
        // Livestock Management Routes
        Route::prefix('livestock')->group(function () {
            Route::resource('cows', CowController::class);
            Route::resource('health-records', HealthRecordController::class);
            Route::resource('vaccinations', VaccinationController::class);
            Route::resource('inseminations', InseminationController::class);
            Route::resource('calvings', CalvingController::class);
            Route::resource('weight-records', WeightRecordController::class);
        });

        // Milk Management Routes
        Route::prefix('milk')->group(function () {
            Route::resource('records', MilkRecordController::class, ['as' => 'milk-records']);
            Route::get('analytics', [MilkRecordController::class, 'analytics'])->name('milk-records.analytics');
            Route::resource('storage', MilkStorageController::class, ['as' => 'milk-storage']);
            Route::resource('dispatches', MilkDispatchController::class, ['as' => 'milk-dispatches']);
            Route::resource('suppliers', MilkSupplierController::class, ['as' => 'milk-suppliers']);
            Route::resource('collections', MilkCollectionController::class, ['as' => 'milk-collections']);
            Route::resource('supplier-payments', SupplierPaymentController::class);
            Route::resource('transportations', MilkTransportationController::class, ['as' => 'milk-transportations']);
            Route::resource('production-targets', MilkProductionTargetController::class);
        });

        // Feed Management Routes
        Route::resource('feeds', FeedController::class);
        Route::resource('feeding-records', FeedingRecordController::class);

        // Employee Management Routes
        Route::resource('employees', EmployeeController::class);
        Route::resource('employee-attendances', EmployeeAttendanceController::class);
        Route::resource('employee-tasks', EmployeeTaskController::class);
        Route::resource('employee-trainings', EmployeeTrainingController::class);
        Route::resource('employee-payrolls', EmployeePayrollController::class);

        // Field & Crop Management Routes
        Route::prefix('farming')->group(function () {
            Route::resource('fields', FieldController::class);
            Route::resource('crops', CropController::class);
            Route::resource('crop-plantings', CropPlantingController::class);
            Route::resource('field-activities', FieldActivityController::class);
            Route::resource('field-harvests', FieldHarvestController::class);
        });

        // Vehicle Management Routes
        Route::resource('vehicles', VehicleController::class);
        Route::resource('vehicle-fuel-logs', VehicleFuelLogController::class);
        Route::resource('vehicle-maintenance-logs', VehicleMaintenanceLogController::class);

        // Insurance Management Routes
        Route::prefix('insurance')->group(function () {
            Route::resource('providers', InsuranceProviderController::class)->names([
                'index' => 'insurance-providers.index',
                'create' => 'insurance-providers.create',
                'store' => 'insurance-providers.store',
                'show' => 'insurance-providers.show',
                'edit' => 'insurance-providers.edit',
                'update' => 'insurance-providers.update',
                'destroy' => 'insurance-providers.destroy'
            ]);
            Route::resource('policies', InsurancePolicyController::class)->names([
                'index' => 'insurance-policies.index',
                'create' => 'insurance-policies.create',
                'store' => 'insurance-policies.store',
                'show' => 'insurance-policies.show',
                'edit' => 'insurance-policies.edit',
                'update' => 'insurance-policies.update',
                'destroy' => 'insurance-policies.destroy'
            ]);
            Route::resource('claims', InsuranceClaimController::class)->names([
                'index' => 'insurance-claims.index',
                'create' => 'insurance-claims.create',
                'store' => 'insurance-claims.store',
                'show' => 'insurance-claims.show',
                'edit' => 'insurance-claims.edit',
                'update' => 'insurance-claims.update',
                'destroy' => 'insurance-claims.destroy'
            ]);
            Route::post('claims/{insuranceClaim}/approve', [InsuranceClaimController::class, 'approve'])->name('insurance-claims.approve');
            Route::post('claims/{insuranceClaim}/deny', [InsuranceClaimController::class, 'deny'])->name('insurance-claims.deny');
        });

        // Financial Management Routes
        Route::prefix('finance')->group(function () {
            Route::resource('chart-of-accounts', ChartOfAccountController::class);
            Route::resource('journals', JournalController::class);
            Route::resource('ledgers', LedgerController::class);
            Route::resource('budgets', BudgetController::class);
            Route::resource('financial-statements', FinancialStatementController::class);
            Route::resource('assets', AssetController::class);
            Route::resource('asset-categories', AssetCategoryController::class);
        });

        // Reports Routes
        Route::prefix('reports')->group(function () {
            Route::get('farm', [ReportController::class, 'farm'])->name('reports.farm');
            Route::get('milk', [ReportController::class, 'milk'])->name('reports.milk');
            Route::get('health', [ReportController::class, 'health'])->name('reports.health');
            Route::get('financial', [ReportController::class, 'financial'])->name('reports.financial');
        });


        // Admin Routes (Role-based access will be handled by middleware)
        Route::middleware('role:admin')->group(function () {
            // Admin specific routes can be added here
        });

        Route::middleware('role:farm_manager')->group(function () {
            // Farm manager specific routes can be added here
        });
    });
});
