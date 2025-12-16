# EXPORT FUNCTIONALITY SETUP GUIDE

## Overview
This guide explains how to set up PDF and Excel export functionality for the Poultry Farm Management System.

---

## Required Packages

### 1. Laravel Excel (for Excel/CSV exports)
```bash
composer require maatwebsite/excel
```

**Configuration:**
```bash
php artisan vendor:publish --provider="Maatwebsite\Excel\ExcelServiceProvider" --tag=config
```

### 2. Laravel DomPDF (for PDF exports)
```bash
composer require barryvdh/laravel-dompdf
```

**Configuration:**
```bash
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

---

## Installation Steps

### Step 1: Install Composer Packages
```bash
composer require maatwebsite/excel
composer require barryvdh/laravel-dompdf
```

### Step 2: Publish Configuration (Optional)
```bash
php artisan vendor:publish --provider="Maatwebsite\Excel\ExcelServiceProvider" --tag=config
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

### Step 3: Clear Cache
```bash
php artisan config:clear
php artisan cache:clear
```

### Step 4: Verify Installation
Check that the following files exist:
- `config/excel.php` (Excel config)
- `config/dompdf.php` (PDF config)

---

## Files Created for Export Functionality

### Services
✅ `app/Services/ReportExportService.php`
- Central service for all export operations
- Methods for PDF, Excel, and CSV exports
- Filename generation utilities

### Export Classes
✅ `app/Exports/Poultry/CostReportExport.php`
- Excel export for cost reports
- Formatted headers and styling
- Calculated fields (cost per bird, FCR, etc.)

✅ `app/Exports/Poultry/BudgetExport.php`
- Excel export for budget vs actual reports
- Variance calculations
- Status indicators

---

## Usage Examples

### In Controllers

#### 1. Cost Report Export
```php
use App\Services\ReportExportService;
use App\Exports\Poultry\CostReportExport;

public function export(Request $request, ReportExportService $exportService)
{
    $format = $request->get('format', 'excel');
    $batches = $this->getBatchesWithFilters($request);
    
    if ($format === 'excel') {
        $export = new CostReportExport($batches, 'breakdown');
        $filename = $exportService->generateFilename('cost_report');
        return $exportService->exportToExcel($export, $filename);
    }
    
    // For PDF export
    $data = ['batches' => $batches];
    $filename = $exportService->generateFilename('cost_report');
    return $exportService->exportToPdf('poultry.reports.cost.pdf', $data, $filename, 'landscape');
}
```

#### 2. Budget Export
```php
use App\Services/ReportExportService;
use App\Exports\Poultry\BudgetExport;

public function export(Budget $budget, ReportExportService $exportService)
{
    $export = new BudgetExport($budget->budgetItems, $budget->name);
    $filename = $exportService->generateFilename('budget_' . $budget->id);
    return $exportService->exportToExcel($export, $filename);
}
```

### In Routes

Add export routes to `routes/poultry.php`:

```php
// Cost Reports Export - Already exists
Route::post('reports/cost/export', [CostReportController::class, 'export'])->name('reports.cost.export');

// Budget Export
Route::get('budgets/{budget}/export', [BudgetController::class, 'export'])->name('budgets.export');
```

### In Views

Add export buttons to your views:

```html
<!-- Excel Export -->
<form action="{{ route('poultry.reports.cost.export') }}" method="POST" style="display: inline;">
    @csrf
    <input type="hidden" name="format" value="excel">
    <!-- Include filter parameters -->
    <button type="submit" class="btn btn-success">
        <i class="fas fa-file-excel mr-1"></i> Export to Excel
    </button>
</form>

<!-- PDF Export -->
<form action="{{ route('poultry.reports.cost.export') }}" method="POST" style="display: inline;">
    @csrf
    <input type="hidden" name="format" value="pdf">
    <button type="submit" class="btn btn-danger">
        <i class="fas fa-file-pdf mr-1"></i> Export to PDF
    </button>
</form>
```

---

## Configuration Options

### Excel Configuration (`config/excel.php`)

Key settings:
```php
'exports' => [
    'chunk_size' => 1000,  // Process in chunks for large datasets
    'pre_calculate_formulas' => false,
    'strict_null_comparison' => false,
],

'extension_detector' => [
    'xlsx' => Excel::XLSX,
    'xlsm' => Excel::XLSX,
    'xltx' => Excel::XLSX,
    'csv' => Excel::CSV,
],
```

### DomPDF Configuration (`config/dompdf.php`)

Key settings:
```php
'show_warnings' => false,
'orientation' => 'portrait',  // or 'landscape'
'defines' => [
    'font_dir' => storage_path('fonts/'),
    'font_cache' => storage_path('fonts/'),
    'temp_dir' => sys_get_temp_dir(),
    'chroot' => realpath(base_path()),
    'enable_font_subsetting' => false,
    'pdf_backend' => 'CPDF',
    'default_media_type' => 'screen',
    'default_paper_size' => 'a4',
    'default_font' => 'serif',
    'dpi' => 96,
    'enable_php' => false,
    'enable_javascript' => true,
    'enable_remote' => true,
    'font_height_ratio' => 1.1,
],
```

---

## Troubleshooting

### Common Issues

#### 1. "Class not found" Error
**Solution:**
```bash
composer dump-autoload
php artisan config:clear
```

#### 2. Font Issues in PDF
**Solution:**
- Install required fonts in `storage/fonts/`
- Update `config/dompdf.php` font directory

#### 3. Memory Issues with Large Exports
**Solution:**
```php
// In export class, use chunking
use Maatwebsite\Excel\Concerns\WithChunkReading;

public function chunkSize(): int
{
    return 1000;
}
```

#### 4. Permission Issues
**Solution:**
```bash
php artisan storage:link
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
```

---

## Performance Optimization

### 1. Enable Chunking for Large Datasets
```php
use Maatwebsite\Excel\Concerns\WithChunkReading;

class CostReportExport implements WithChunkReading
{
    public function chunkSize(): int
    {
        return 500;  // Process 500 rows at a time
    }
}
```

### 2. Queue Exports for Large Files
```php
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\BeforeExport;

$export = new CostReportExport($batches);
return Excel::queue($export, 'cost-report.xlsx')->chain([
    new NotifyUserOfCompletedExport(request()->user()),
]);
```

### 3. Cache Expensive Queries
```php
$batches = Cache::remember('export_batches_' . $userId, 300, function() {
    return PoultryBatch::with(['farm', 'batchCost'])->get();
});
```

---

## Security Considerations

### 1. Authorize Exports
```php
public function export(Request $request)
{
    $this->authorize('export', PoultryBatch::class);
    // ... export logic
}
```

### 2. Limit Export Size
```php
$limit = 10000;  // Max rows
$batches = PoultryBatch::limit($limit)->get();

if ($request->user()->hasRole('admin')) {
    $batches = PoultryBatch::all();  // No limit for admins
}
```

### 3. Sanitize Filenames
```php
$filename = preg_replace('/[^a-zA-Z0-9-_]/', '', $request->input('filename'));
$filename = $exportService->generateFilename($filename);
```

---

## Testing

### Test Excel Export
```php
public function test_can_export_cost_report()
{
    $response = $this->post(route('poultry.reports.cost.export'), [
        'format' => 'excel',
        'farm_id' => 1,
    ]);
    
    $response->assertStatus(200);
    $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
}
```

### Test PDF Export
```php
public function test_can_export_budget_pdf()
{
    $budget = Budget::factory()->create();
    
    $response = $this->get(route('poultry.budgets.export', [
        'budget' => $budget,
        'format' => 'pdf'
    ]));
    
    $response->assertStatus(200);
    $response->assertHeader('content-type', 'application/pdf');
}
```

---

## Next Steps

1. ✅ Install composer packages
2. ✅ Verify export classes exist
3. ⏳ Add export routes to controllers
4. ⏳ Create PDF templates (if needed)
5. ⏳ Test exports with sample data
6. ⏳ Configure queue workers for large exports (optional)

---

## Support Resources

- **Laravel Excel Docs:** https://docs.laravel-excel.com/
- **DomPDF Docs:** https://github.com/barryvdh/laravel-dompdf
- **PhpSpreadsheet:** https://phpspreadsheet.readthedocs.io/

---

**Status:** Export foundation ready - requires package installation  
**Estimated Setup Time:** 15-30 minutes  
**Version:** 1.0
