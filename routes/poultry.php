<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Poultry\FarmController;
use App\Http\Controllers\Poultry\HouseController;
use App\Http\Controllers\Poultry\ProductionCycleController;
use App\Http\Controllers\Poultry\BatchController;
use App\Http\Controllers\Poultry\ProductionRecordController;
use App\Http\Controllers\Poultry\EggCollectionController;
use App\Http\Controllers\Poultry\FeedController;
use App\Http\Controllers\Poultry\FeedIssuanceController;
use App\Http\Controllers\Poultry\WarehouseController;
use App\Http\Controllers\Poultry\InventoryController;
use App\Http\Controllers\Poultry\InventoryTransactionController;
use App\Http\Controllers\Poultry\HealthRecordController;
use App\Http\Controllers\Poultry\VaccinationScheduleController;
use App\Http\Controllers\Poultry\CustomerController;
use App\Http\Controllers\Poultry\OrderController;
use App\Http\Controllers\Poultry\InvoiceController;
use App\Http\Controllers\Poultry\PaymentController;
use App\Http\Controllers\Poultry\HarvestController;
use App\Http\Controllers\Poultry\BatchCostController;
use App\Http\Controllers\Poultry\FinancialReportController;
use App\Http\Controllers\Poultry\AnalyticsController;
use App\Http\Controllers\Poultry\StaffController;

/*
|--------------------------------------------------------------------------
| Poultry Management Routes
|--------------------------------------------------------------------------
|
| Here are all routes for the Poultry Farm Management System (PFMS).
| All routes are protected by auth middleware and prefixed with 'poultry'.
|
*/

Route::middleware(['auth'])->prefix('poultry')->name('poultry.')->group(function () {
    
    // Dashboard
    Route::get('/', function () {
        return view('poultry.dashboard');
    })->name('dashboard');

    // ======================
    // FARM MANAGEMENT ROUTES
    // ======================
    Route::resource('farms', FarmController::class);
    Route::get('farms/{farm}/dashboard', [FarmController::class, 'dashboard'])->name('farms.dashboard');
    Route::get('farms/{farm}/performance', [FarmController::class, 'performance'])->name('farms.performance');

    // ======================
    // HOUSE MANAGEMENT ROUTES
    // ======================
    Route::resource('/houses', HouseController::class);
    Route::post('houses/{house}/update-occupancy', [HouseController::class, 'updateOccupancy'])->name('houses.update-occupancy');
    
    // ======================
    // PRODUCTION CYCLE ROUTES
    // ======================
    Route::resource('cycles', ProductionCycleController::class);
    Route::post('cycles/{cycle}/complete', [ProductionCycleController::class, 'complete'])->name('cycles.complete');
    Route::get('cycles/{cycle}/profitability', [ProductionCycleController::class, 'profitability'])->name('cycles.profitability');
    
    // ======================
    // BATCH MANAGEMENT ROUTES
    // ======================
    Route::resource('batches', BatchController::class);
    Route::get('batches/{batch}/dashboard', [BatchController::class, 'dashboard'])->name('batches.dashboard');
    Route::post('batches/{batch}/update-mortality', [BatchController::class, 'updateMortality'])->name('batches.update-mortality');
    
    // ======================
    // DAILY PRODUCTION ROUTES
    // ======================
    Route::resource('production-records', ProductionRecordController::class);
    Route::get('production-records/batch/{batch}', [ProductionRecordController::class, 'byBatch'])->name('production-records.by-batch');
    
    // ======================
    // EGG COLLECTION ROUTES
    // ======================
    Route::resource('egg-collections', EggCollectionController::class);
    Route::get('egg-collections/batch/{batch}', [EggCollectionController::class, 'byBatch'])->name('egg-collections.by-batch');
    Route::post('egg-collections/{eggCollection}/calculate-trays', [EggCollectionController::class, 'calculateTrays'])->name('egg-collections.calculate-trays');
    
    // ======================
    // FEED MANAGEMENT ROUTES
    // ======================
    Route::resource('feeds', FeedController::class);
    Route::get('feeds/low-stock', [FeedController::class, 'lowStock'])->name('feeds.low-stock');
    
    Route::resource('feed-issuances', FeedIssuanceController::class);
    Route::get('feed-issuances/batch/{batch}', [FeedIssuanceController::class, 'byBatch'])->name('feed-issuances.by-batch');
    
    // ======================
    // WAREHOUSE ROUTES
    // ======================
    Route::resource('warehouses', WarehouseController::class);
    Route::get('warehouses/{warehouse}/inventory', [WarehouseController::class, 'inventory'])->name('warehouses.inventory');
    
    // ======================
    // INVENTORY ROUTES
    // ======================
    Route::resource('inventory', InventoryController::class);
    Route::get('inventory/low-stock', [InventoryController::class, 'lowStock'])->name('inventory.low-stock');
    Route::get('inventory/expiring-soon', [InventoryController::class, 'expiringSoon'])->name('inventory.expiring-soon');
    Route::post('inventory/{inventory}/adjust', [InventoryController::class, 'adjust'])->name('inventory.adjust');
    
    Route::resource('inventory-transactions', InventoryTransactionController::class);
    
    // ======================
    // HEALTH MANAGEMENT ROUTES
    // ======================
    Route::resource('health-records', HealthRecordController::class);
    Route::get('health-records/batch/{batch}', [HealthRecordController::class, 'byBatch'])->name('health-records.by-batch');
    Route::post('health-records/{healthRecord}/resolve', [HealthRecordController::class, 'resolve'])->name('health-records.resolve');
    
    Route::resource('vaccination-schedules', VaccinationScheduleController::class);
    Route::get('vaccination-schedules/due-today', [VaccinationScheduleController::class, 'dueToday'])->name('vaccination-schedules.due-today');
    Route::post('vaccination-schedules/{schedule}/complete', [VaccinationScheduleController::class, 'complete'])->name('vaccination-schedules.complete');
    
    // ======================
    // CUSTOMER & SALES ROUTES
    // ======================
    Route::resource('customers', CustomerController::class);
    Route::get('customers/{customer}/orders', [CustomerController::class, 'orders'])->name('customers.orders');
    Route::get('customers/{customer}/statements', [CustomerController::class, 'statement'])->name('customers.statement');
    
    Route::resource('orders', OrderController::class);
    Route::post('orders/{order}/confirm', [OrderController::class, 'confirm'])->name('orders.confirm');
    Route::post('orders/{order}/deliver', [OrderController::class, 'deliver'])->name('orders.deliver');
    
    Route::resource('invoices', InvoiceController::class);
    Route::post('invoices/{invoice}/send', [InvoiceController::class, 'send'])->name('invoices.send');
    Route::get('invoices/{invoice}/pdf', [InvoiceController::class, 'pdf'])->name('invoices.pdf');
    
    Route::resource('payments', PaymentController::class);
    Route::post('payments/{payment}/allocate', [PaymentController::class, 'allocate'])->name('payments.allocate');
    
    // ======================
    // HARVEST ROUTES
    // ======================
    Route::resource('harvests', HarvestController::class);
    Route::get('harvests/batch/{batch}', [HarvestController::class, 'byBatch'])->name('harvests.by-batch');
    
    // ======================
    // COST ACCOUNTING ROUTES
    // ======================
    Route::resource('batch-costs', BatchCostController::class);
    Route::post('batch-costs/calculate/{batch}', [BatchCostController::class, 'calculate'])->name('batch-costs.calculate');
    Route::get('batch-costs/{batchCost}/breakdown', [BatchCostController::class, 'breakdown'])->name('batch-costs.breakdown');
    
    // ======================
    // FINANCIAL REPORTS ROUTES
    // ======================
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/financial', [FinancialReportController::class, 'index'])->name('financial.index');
        Route::get('/trial-balance', [FinancialReportController::class, 'trialBalance'])->name('trial-balance');
        Route::get('/income-statement', [FinancialReportController::class, 'incomeStatement'])->name('income-statement');
        Route::get('/balance-sheet', [FinancialReportController::class, 'balanceSheet'])->name('balance-sheet');
        Route::get('/cash-flow', [FinancialReportController::class, 'cashFlow'])->name('cash-flow');
    });
    
    // ======================
    // PROFITABILITY ANALYSIS ROUTES
    // ======================
    Route::prefix('profitability')->name('profitability.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Poultry\BatchProfitabilityController::class, 'index'])->name('index');
        Route::get('/{batch}', [\App\Http\Controllers\Poultry\BatchProfitabilityController::class, 'show'])->name('show');
        Route::post('/compare', [\App\Http\Controllers\Poultry\BatchProfitabilityController::class, 'compare'])->name('compare');
        Route::get('/farm/summary', [\App\Http\Controllers\Poultry\BatchProfitabilityController::class, 'farmSummary'])->name('farm-summary');
        Route::get('/top/performers', [\App\Http\Controllers\Poultry\BatchProfitabilityController::class, 'topPerformers'])->name('top-performers');
        Route::post('/export', [\App\Http\Controllers\Poultry\BatchProfitabilityController::class, 'export'])->name('export');
    });
    
    // ======================
    // COST ANALYSIS REPORTS ROUTES
    // ======================
    Route::prefix('reports/cost')->name('reports.cost.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Poultry\CostReportController::class, 'index'])->name('index');
        Route::get('/breakdown', [\App\Http\Controllers\Poultry\CostReportController::class, 'costBreakdown'])->name('breakdown');
        Route::get('/feed-analysis', [\App\Http\Controllers\Poultry\CostReportController::class, 'feedAnalysis'])->name('feed-analysis');
        Route::get('/labor-overhead', [\App\Http\Controllers\Poultry\CostReportController::class, 'laborOverhead'])->name('labor-overhead');
        Route::get('/variance', [\App\Http\Controllers\Poultry\CostReportController::class, 'variance'])->name('variance');
        Route::post('/export', [\App\Http\Controllers\Poultry\CostReportController::class, 'export'])->name('export');
    });
    
    // ======================
    // BUDGET MANAGEMENT ROUTES
    // ======================
    Route::resource('budgets', \App\Http\Controllers\Poultry\BudgetController::class);
    Route::get('budgets/{budget}/vs-actual', [\App\Http\Controllers\Poultry\BudgetController::class, 'vsActual'])->name('budgets.vs-actual');
    Route::post('budgets/{budget}/update-actuals', [\App\Http\Controllers\Poultry\BudgetController::class, 'updateActuals'])->name('budgets.update-actuals');
    Route::post('budgets/{budget}/approve', [\App\Http\Controllers\Poultry\BudgetController::class, 'approve'])->name('budgets.approve');
    Route::get('budgets/{budget}/export', [\App\Http\Controllers\Poultry\BudgetController::class, 'export'])->name('budgets.export');
    
    // ======================
    // ANALYTICS ROUTES
    // ======================
    Route::prefix('analytics')->name('analytics.')->group(function () {
        Route::get('/', [AnalyticsController::class, 'index'])->name('index');
        Route::get('/production-overview', [AnalyticsController::class, 'production'])->name('production');
        Route::get('/sales-overview', [AnalyticsController::class, 'sales'])->name('sales');
        Route::get('/financial-overview', [AnalyticsController::class, 'financial'])->name('financial');
    });
    
    // ======================
    // PRODUCTION ANALYTICS ROUTES
    // ======================
    Route::prefix('analytics/production')->name('analytics.production.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Poultry\ProductionAnalyticsController::class, 'index'])->name('index');
        Route::get('/batch-performance', [\App\Http\Controllers\Poultry\ProductionAnalyticsController::class, 'batchPerformance'])->name('batch-performance');
        Route::get('/mortality-analysis', [\App\Http\Controllers\Poultry\ProductionAnalyticsController::class, 'mortalityAnalysis'])->name('mortality-analysis');
        Route::get('/feed-efficiency', [\App\Http\Controllers\Poultry\ProductionAnalyticsController::class, 'feedEfficiency'])->name('feed-efficiency');
        Route::get('/trends', [\App\Http\Controllers\Poultry\ProductionAnalyticsController::class, 'productionTrends'])->name('trends');
    });
    
    // ======================
    // FINANCIAL ANALYTICS ROUTES
    // ======================
    Route::prefix('analytics/financial')->name('analytics.financial.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Poultry\FinancialAnalyticsController::class, 'index'])->name('index');
        Route::get('/cash-flow', [\App\Http\Controllers\Poultry\FinancialAnalyticsController::class, 'cashFlow'])->name('cash-flow');
        Route::get('/ratios', [\App\Http\Controllers\Poultry\FinancialAnalyticsController::class, 'ratios'])->name('ratios');
        Route::get('/revenue-trends', [\App\Http\Controllers\Poultry\FinancialAnalyticsController::class, 'revenueTrends'])->name('revenue-trends');
        Route::get('/profitability', [\App\Http\Controllers\Poultry\FinancialAnalyticsController::class, 'profitability'])->name('profitability');
    });
    
    // ======================
    // COMPARATIVE ANALYSIS ROUTES
    // ======================
    Route::prefix('analytics/comparative')->name('analytics.comparative.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Poultry\ComparativeAnalysisController::class, 'index'])->name('index');
        Route::get('/batch-compare', [\App\Http\Controllers\Poultry\ComparativeAnalysisController::class, 'compareBatches'])->name('batch-compare');
        Route::get('/farm-compare', [\App\Http\Controllers\Poultry\ComparativeAnalysisController::class, 'compareFarms'])->name('farm-compare');
        Route::get('/period-compare', [\App\Http\Controllers\Poultry\ComparativeAnalysisController::class, 'comparePeriods'])->name('period-compare');
    });
    
    // ======================
    // REPORT BUILDER ROUTES
    // ======================
    Route::prefix('reports/builder')->name('reports.builder.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Poultry\ReportBuilderController::class, 'index'])->name('index');
        Route::get('/generate', [\App\Http\Controllers\Poultry\ReportBuilderController::class, 'generate'])->name('generate');
    });
    
    // ======================
    // HR MANAGEMENT ROUTES
    // ======================
    Route::resource('staff', StaffController::class);
    Route::put('staff/{staff}/complete', [StaffController::class, 'complete'])->name('staff.complete');
    Route::get('staff/farm/{farmId}', [StaffController::class, 'getByFarm'])->name('staff.by-farm');
});
