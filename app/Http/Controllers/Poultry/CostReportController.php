<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\PoultryBatch;
use App\Models\PoultryFarm;
use App\Models\FeedIssuance;
use App\Models\BatchCost;
use App\Services\CostAccountingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CostReportController extends Controller
{
    protected CostAccountingService $costService;

    public function __construct(CostAccountingService $costService)
    {
        $this->costService = $costService;
    }

    /**
     * Cost reports index
     */
    public function index()
    {
        return view('poultry.reports.cost.index');
    }

    /**
     * Cost breakdown report
     */
    public function costBreakdown(Request $request)
    {
        $query = PoultryBatch::with(['farm', 'house']);

        // Apply filters
        if ($request->has('farm_id')) {
            $query->where('farm_id', $request->farm_id);
        }
        if ($request->has('batch_type')) {
            $query->where('batch_type', $request->batch_type);
        }
        if ($request->has('start_date')) {
            $query->where('start_date', '>=', $request->start_date);
        }
        if ($request->has('end_date')) {
            $query->where('start_date', '<=', $request->end_date);
        }

        $batches = $query->latest('start_date')->get();

        // Calculate costs for each batch
        $batchData = $batches->map(function($batch) {
            $costs = $this->costService->calculateBatchCosts($batch);
            $breakdown = $this->costService->getCostBreakdown($batch);
            
            return [
                'batch' => $batch,
                'costs' => $costs,
                'breakdown' => $breakdown,
            ];
        });

        // Calculate aggregates
        $totalCosts = [
            'chick_cost' => $batches->sum(fn($b) => $this->costService->calculateBatchCosts($b)['chick_cost']),
            'feed_cost' => $batches->sum(fn($b) => $this->costService->calculateBatchCosts($b)['feed_cost']),
            'medication_cost' => $batches->sum(fn($b) => $this->costService->calculateBatchCosts($b)['medication_cost']),
            'labor_cost' => $batches->sum(fn($b) => $this->costService->calculateBatchCosts($b)['labor_cost']),
            'utilities_cost' => $batches->sum(fn($b) => $this->costService->calculateBatchCosts($b)['utilities_cost']),
            'overhead_cost' => $batches->sum(fn($b) => $this->costService->calculateBatchCosts($b)['overhead_cost']),
            'mortality_cost' => $batches->sum(fn($b) => $this->costService->calculateBatchCosts($b)['mortality_cost']),
            'other_costs' => $batches->sum(fn($b) => $this->costService->calculateBatchCosts($b)['other_costs']),
        ];
        $totalCosts['total'] = array_sum($totalCosts);

        $farms = PoultryFarm::active()->get();

        return view('poultry.reports.cost.breakdown', compact(
            'batchData',
            'totalCosts',
            'farms'
        ));
    }

    /**
     * Feed cost analysis
     */
    public function feedAnalysis(Request $request)
    {
        $query = PoultryBatch::with(['farm', 'feedIssuances']);

        // Apply filters
        if ($request->has('farm_id')) {
            $query->where('farm_id', $request->farm_id);
        }
        if ($request->has('batch_type')) {
            $query->where('batch_type', $request->batch_type);
        }
        if ($request->has('start_date')) {
            $query->where('start_date', '>=', $request->start_date);
        }

        $batches = $query->latest('start_date')->get();

        // Calculate feed metrics
        $feedData = $batches->map(function($batch) {
            $feedCost = $this->costService->calculateBatchCosts($batch)['feed_cost'];
            $totalFeedKg = FeedIssuance::where('batch_id', $batch->id)->sum('quantity');
            $fcr = $this->costService->calculatePerformanceMetrics($batch)['fcr'];
            
            return [
                'batch' => $batch,
                'feed_cost' => $feedCost,
                'feed_quantity' => $totalFeedKg,
                'fcr' => $fcr,
                'cost_per_kg' => $totalFeedKg > 0 ? $feedCost / $totalFeedKg : 0,
            ];
        });

        // Trends
        $monthlyTrends = $this->calculateMonthlyFeedTrends($batches);
        
        // Best/worst FCR
        $sortedByFCR = $feedData->sortBy('fcr')->filter(fn($d) => $d['fcr'] > 0);
        $bestFCR = $sortedByFCR->take(5);
        $worstFCR = $sortedByFCR->reverse()->take(5);

        $farms = PoultryFarm::active()->get();

        return view('poultry.reports.cost.feed-analysis', compact(
            'feedData',
            'monthlyTrends',
            'bestFCR',
            'worstFCR',
            'farms'
        ));
    }

    /**
     * Labor and overhead analysis
     */
    public function laborOverhead(Request $request)
    {
        $query = PoultryBatch::with(['farm', 'costs']);

        // Apply filters
        if ($request->has('farm_id')) {
            $query->where('farm_id', $request->farm_id);
        }
        if ($request->has('start_date')) {
            $query->where('start_date', '>=', $request->start_date);
        }
        if ($request->has('end_date')) {
            $query->where('start_date', '<=', $request->end_date);
        }

        $batches = $query->latest('start_date')->get();

        // Calculate labor and overhead
        $analysisData = $batches->map(function($batch) {
            $costs = $this->costService->calculateBatchCosts($batch);
            $totalCost = $costs['total_cost'];
            
            return [
                'batch' => $batch,
                'labor_cost' => $costs['labor_cost'],
                'utilities_cost' => $costs['utilities_cost'],
                'overhead_cost' => $costs['overhead_cost'],
                'other_costs' => $costs['other_costs'],
                'total_indirect' => $costs['labor_cost'] + $costs['utilities_cost'] + $costs['overhead_cost'] + $costs['other_costs'],
                'indirect_percentage' => $totalCost > 0 ? (($costs['labor_cost'] + $costs['utilities_cost'] + $costs['overhead_cost'] + $costs['other_costs']) / $totalCost) * 100 : 0,
            ];
        });

        // Farm-level summary
        $farmSummary = $batches->groupBy('farm_id')->map(function($farmBatches) {
            $totalLabor = $farmBatches->sum(function($b) {
                return $this->costService->calculateBatchCosts($b)['labor_cost'];
            });
            $totalUtilities = $farmBatches->sum(function($b) {
                return $this->costService->calculateBatchCosts($b)['utilities_cost'];
            });
            $totalOverhead = $farmBatches->sum(function($b) {
                return $this->costService->calculateBatchCosts($b)['overhead_cost'];
            });

            return [
                'farm' => $farmBatches->first()->farm,
                'batch_count' => $farmBatches->count(),
                'labor_cost' => $totalLabor,
                'utilities_cost' => $totalUtilities,
                'overhead_cost' => $totalOverhead,
                'total' => $totalLabor + $totalUtilities + $totalOverhead,
            ];
        });

        $farms = PoultryFarm::active()->get();

        return view('poultry.reports.cost.labor-overhead', compact(
            'analysisData',
            'farmSummary',
            'farms'
        ));
    }

    /**
     * Cost variance analysis
     */
    public function variance(Request $request)
    {
        $batches = PoultryBatch::with(['farm'])
            ->where('batch_type', $request->input('batch_type', 'broilers'))
            ->latest('start_date')
            ->limit(20)
            ->get();

        // Calculate average costs
        $avgCosts = [
            'chick_cost' => $batches->avg(fn($b) => $this->costService->calculateBatchCosts($b)['chick_cost']),
            'feed_cost' => $batches->avg(fn($b) => $this->costService->calculateBatchCosts($b)['feed_cost']),
            'medication_cost' => $batches->avg(fn($b) => $this->costService->calculateBatchCosts($b)['medication_cost']),
            'labor_cost' => $batches->avg(fn($b) => $this->costService->calculateBatchCosts($b)['labor_cost']),
            'total_cost' => $batches->avg(fn($b) => $this->costService->calculateBatchCosts($b)['total_cost']),
        ];

        // Calculate variance for each batch
        $varianceData = $batches->map(function($batch) use ($avgCosts) {
            $costs = $this->costService->calculateBatchCosts($batch);
            
            return [
                'batch' => $batch,
                'costs' => $costs,
                'variances' => [
                    'chick_cost' => $costs['chick_cost'] - $avgCosts['chick_cost'],
                    'feed_cost' => $costs['feed_cost'] - $avgCosts['feed_cost'],
                    'medication_cost' => $costs['medication_cost'] - $avgCosts['medication_cost'],
                    'labor_cost' => $costs['labor_cost'] - $avgCosts['labor_cost'],
                    'total_cost' => $costs['total_cost'] - $avgCosts['total_cost'],
                ],
            ];
        });

        return view('poultry.reports.cost.variance', compact(
            'varianceData',
            'avgCosts'
        ));
    }

    /**
     * Calculate monthly feed trends
     */
    protected function calculateMonthlyFeedTrends($batches)
    {
        return $batches->groupBy(function($batch) {
            return $batch->start_date->format('Y-m');
        })->map(function($monthBatches, $month) {
            $totalFeed = $monthBatches->sum(function($b) {
                return FeedIssuance::where('batch_id', $b->id)->sum('quantity');
            });
            $totalCost = $monthBatches->sum(function($b) {
                return $this->costService->calculateBatchCosts($b)['feed_cost'];
            });
            $avgFCR = $monthBatches->avg(function($b) {
                return $this->costService->calculatePerformanceMetrics($b)['fcr'];
            });

            return [
                'month' => $month,
                'total_feed_kg' => $totalFeed,
                'total_cost' => $totalCost,
                'avg_fcr' => $avgFCR,
                'batches' => $monthBatches->count(),
            ];
        })->sortKeys();
    }

    /**
     * Export cost report
     */
    public function export(Request $request)
    {
        $format = $request->input('format', 'excel');
        
        // Get filtered batches
        $query = PoultryBatch::with(['farm', 'house', 'batchCost']);
        
        if ($request->has('farm_id')) {
            $query->where('farm_id', $request->farm_id);
        }
        if ($request->has('batch_type')) {
            $query->where('batch_type', $request->batch_type);
        }
        if ($request->has('start_date')) {
            $query->where('start_date', '>=', $request->start_date);
        }
        if ($request->has('end_date')) {
            $query->where('start_date', '<=', $request->end_date);
        }
        
        $batches = $query->latest('start_date')->get();
        
        // Determine report type
        $reportType = $request->input('report_type', 'breakdown');
        
        if ($format === 'excel' || $format === 'csv') {
            $exportService = app(\App\Services\ReportExportService::class);
            $export = new \App\Exports\Poultry\CostReportExport($batches, $reportType);
            $filename = $exportService->generateFilename('cost_report_' . $reportType);
            
            if ($format === 'csv') {
                return $exportService->exportToCsv($export, $filename);
            }
            
            return $exportService->exportToExcel($export, $filename);
        }
        
        // PDF export would go here when packages are installed
        return redirect()->back()->with('info', 'Please install export packages: composer require maatwebsite/excel barryvdh/laravel-dompdf');
    }
}
