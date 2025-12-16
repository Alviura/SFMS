<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Farm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ComparativeAnalysisController extends Controller
{
    /**
     * Display comparative analysis dashboard
     */
    public function index()
    {
        $farms = Farm::where('status', 'active')->get();
        $batches = Batch::with('farm')
            ->whereIn('status', ['active', 'completed'])
            ->orderBy('start_date', 'desc')
            ->take(50)
            ->get();

        return view('poultry.analytics.comparative.index', compact('farms', 'batches'));
    }

    /**
     * Compare two batches side-by-side
     */
    public function compareBatches(Request $request)
    {
        $request->validate([
            'batch1_id' => 'required|exists:batches,id',
            'batch2_id' => 'required|exists:batches,id|different:batch1_id',
        ]);

        $batch1 = Batch::with(['farm', 'productionRecords', 'feedIssuances', 'costs'])
            ->findOrFail($request->batch1_id);
        $batch2 = Batch::with(['farm', 'productionRecords', 'feedIssuances', 'costs'])
            ->findOrFail($request->batch2_id);

        // Calculate metrics for batch 1
        $batch1Metrics = $this->calculateBatchMetrics($batch1);
        
        // Calculate metrics for batch 2
        $batch2Metrics = $this->calculateBatchMetrics($batch2);

        // Calculate differences
        $differences = $this->calculateDifferences($batch1Metrics, $batch2Metrics);

        $farms = Farm::where('status', 'active')->get();
        $batches = Batch::with('farm')
            ->whereIn('status', ['active', 'completed'])
            ->orderBy('start_date', 'desc')
            ->take(50)
            ->get();

        return view('poultry.analytics.comparative.batch-compare', compact(
            'batch1', 'batch2', 'batch1Metrics', 'batch2Metrics', 'differences', 'farms', 'batches'
        ));
    }

    /**
     * Compare two farms side-by-side
     */
    public function compareFarms(Request $request)
    {
        $request->validate([
            'farm1_id' => 'required|exists:farms,id',
            'farm2_id' => 'required|exists:farms,id|different:farm1_id',
            'period' => 'nullable|in:month,quarter,year',
        ]);

        $period = $request->input('period', 'year');

        $farm1 = Farm::with('batches')->findOrFail($request->farm1_id);
        $farm2 = Farm::with('batches')->findOrFail($request->farm2_id);

        // Get date ranges based on period
        $dateRange = $this->getDateRange($period);

        // Calculate metrics for farm 1
        $farm1Metrics = $this->calculateFarmMetrics($farm1, $dateRange);
        
        // Calculate metrics for farm 2
        $farm2Metrics = $this->calculateFarmMetrics($farm2, $dateRange);

        // Calculate differences
        $differences = $this->calculateDifferences($farm1Metrics, $farm2Metrics);

        $farms = Farm::where('status', 'active')->get();

        return view('poultry.analytics.comparative.farm-compare', compact(
            'farm1', 'farm2', 'farm1Metrics', 'farm2Metrics', 'differences', 'farms', 'period', 'dateRange'
        ));
    }

    /**
     * Compare periods (current vs previous)
     */
    public function comparePeriods(Request $request)
    {
        $request->validate([
            'period_type' => 'required|in:month,quarter,year',
            'farm_id' => 'nullable|exists:farms,id',
        ]);

        $periodType = $request->period_type;
        $farmId = $request->farm_id;

        // Get current and previous period date ranges
        $currentPeriod = $this->getDateRange($periodType);
        $previousPeriod = $this->getPreviousDateRange($periodType);

        // Get metrics for current period
        $currentMetrics = $this->getPeriodMetrics($currentPeriod, $farmId);
        
        // Get metrics for previous period
        $previousMetrics = $this->getPeriodMetrics($previousPeriod, $farmId);

        // Calculate differences
        $differences = $this->calculateDifferences($currentMetrics, $previousMetrics);

        $farms = Farm::where('status', 'active')->get();

        return view('poultry.analytics.comparative.period-compare', compact(
            'currentPeriod', 'previousPeriod', 'currentMetrics', 'previousMetrics', 
            'differences', 'periodType', 'farmId', 'farms'
        ));
    }

    /**
     * Calculate comprehensive metrics for a batch
     */
    private function calculateBatchMetrics($batch)
    {
        $totalFeedCost = $batch->feedIssuances->sum('cost');
        $totalCosts = $batch->costs->sum('amount');
        $currentBirds = $batch->initial_quantity - $batch->mortality_count;
        $daysActive = $batch->start_date ? now()->diffInDays($batch->start_date) : 0;

        // Production metrics
        $totalEggs = $batch->productionRecords->sum('eggs_collected');
        $avgDailyProduction = $batch->productionRecords->avg('eggs_collected') ?? 0;

        // FCR calculation
        $totalFeedKg = $batch->feedIssuances->sum('quantity_kg');
        $totalWeightGain = $currentBirds * 2.5; // Approximate
        $fcr = $totalWeightGain > 0 ? $totalFeedKg / $totalWeightGain : 0;

        // Financial metrics
        $revenue = $totalEggs * 0.15; // Approximate egg price
        $profit = $revenue - $totalCosts;
        $profitMargin = $revenue > 0 ? ($profit / $revenue) * 100 : 0;

        return [
            'batch_code' => $batch->batch_code,
            'farm_name' => $batch->farm->name,
            'batch_type' => $batch->batch_type,
            'initial_quantity' => $batch->initial_quantity,
            'current_quantity' => $currentBirds,
            'mortality_count' => $batch->mortality_count,
            'mortality_rate' => $batch->initial_quantity > 0 ? ($batch->mortality_count / $batch->initial_quantity) * 100 : 0,
            'days_active' => $daysActive,
            'total_eggs' => $totalEggs,
            'avg_daily_production' => $avgDailyProduction,
            'eggs_per_bird' => $batch->initial_quantity > 0 ? $totalEggs / $batch->initial_quantity : 0,
            'total_feed_kg' => $totalFeedKg,
            'feed_cost' => $totalFeedCost,
            'fcr' => $fcr,
            'total_costs' => $totalCosts,
            'revenue' => $revenue,
            'profit' => $profit,
            'profit_margin' => $profitMargin,
            'cost_per_bird' => $batch->initial_quantity > 0 ? $totalCosts / $batch->initial_quantity : 0,
            'revenue_per_bird' => $batch->initial_quantity > 0 ? $revenue / $batch->initial_quantity : 0,
        ];
    }

    /**
     * Calculate comprehensive metrics for a farm
     */
    private function calculateFarmMetrics($farm, $dateRange)
    {
        $batches = $farm->batches()
            ->whereBetween('start_date', [$dateRange['start'], $dateRange['end']])
            ->with(['productionRecords', 'feedIssuances', 'costs'])
            ->get();

        $totalBatches = $batches->count();
        $activeBatches = $batches->where('status', 'active')->count();
        $completedBatches = $batches->where('status', 'completed')->count();

        $totalBirds = $batches->sum('initial_quantity');
        $totalMortality = $batches->sum('mortality_count');
        $avgMortalityRate = $totalBirds > 0 ? ($totalMortality / $totalBirds) * 100 : 0;

        $totalEggs = $batches->sum(function($batch) {
            return $batch->productionRecords->sum('eggs_collected');
        });

        $totalFeedCost = $batches->sum(function($batch) {
            return $batch->feedIssuances->sum('cost');
        });

        $totalCosts = $batches->sum(function($batch) {
            return $batch->costs->sum('amount');
        });

        $revenue = $totalEggs * 0.15; // Approximate
        $profit = $revenue - $totalCosts;
        $profitMargin = $revenue > 0 ? ($profit / $revenue) * 100 : 0;

        $avgFCR = $batches->avg(function($batch) {
            $totalFeedKg = $batch->feedIssuances->sum('quantity_kg');
            $currentBirds = $batch->initial_quantity - $batch->mortality_count;
            $totalWeightGain = $currentBirds * 2.5;
            return $totalWeightGain > 0 ? $totalFeedKg / $totalWeightGain : 0;
        });

        return [
            'farm_name' => $farm->name,
            'total_batches' => $totalBatches,
            'active_batches' => $activeBatches,
            'completed_batches' => $completedBatches,
            'total_birds' => $totalBirds,
            'total_mortality' => $totalMortality,
            'avg_mortality_rate' => $avgMortalityRate,
            'total_eggs' => $totalEggs,
            'avg_eggs_per_batch' => $totalBatches > 0 ? $totalEggs / $totalBatches : 0,
            'total_feed_cost' => $totalFeedCost,
            'avg_fcr' => $avgFCR,
            'total_costs' => $totalCosts,
            'revenue' => $revenue,
            'profit' => $profit,
            'profit_margin' => $profitMargin,
            'avg_cost_per_batch' => $totalBatches > 0 ? $totalCosts / $totalBatches : 0,
            'avg_revenue_per_batch' => $totalBatches > 0 ? $revenue / $totalBatches : 0,
        ];
    }

    /**
     * Calculate metrics for a specific period
     */
    private function getPeriodMetrics($dateRange, $farmId = null)
    {
        $query = Batch::with(['productionRecords', 'feedIssuances', 'costs'])
            ->whereBetween('start_date', [$dateRange['start'], $dateRange['end']]);

        if ($farmId) {
            $query->where('farm_id', $farmId);
        }

        $batches = $query->get();

        $totalBatches = $batches->count();
        $totalBirds = $batches->sum('initial_quantity');
        $totalMortality = $batches->sum('mortality_count');

        $totalEggs = $batches->sum(function($batch) {
            return $batch->productionRecords->sum('eggs_collected');
        });

        $totalFeedCost = $batches->sum(function($batch) {
            return $batch->feedIssuances->sum('cost');
        });

        $totalCosts = $batches->sum(function($batch) {
            return $batch->costs->sum('amount');
        });

        $revenue = $totalEggs * 0.15;
        $profit = $revenue - $totalCosts;
        $profitMargin = $revenue > 0 ? ($profit / $revenue) * 100 : 0;

        return [
            'period_label' => $dateRange['label'],
            'total_batches' => $totalBatches,
            'total_birds' => $totalBirds,
            'total_mortality' => $totalMortality,
            'mortality_rate' => $totalBirds > 0 ? ($totalMortality / $totalBirds) * 100 : 0,
            'total_eggs' => $totalEggs,
            'avg_eggs_per_batch' => $totalBatches > 0 ? $totalEggs / $totalBatches : 0,
            'total_feed_cost' => $totalFeedCost,
            'total_costs' => $totalCosts,
            'revenue' => $revenue,
            'profit' => $profit,
            'profit_margin' => $profitMargin,
        ];
    }

    /**
     * Calculate percentage differences between two sets of metrics
     */
    private function calculateDifferences($metrics1, $metrics2)
    {
        $differences = [];
        
        foreach ($metrics1 as $key => $value1) {
            if (is_numeric($value1) && isset($metrics2[$key]) && is_numeric($metrics2[$key])) {
                $value2 = $metrics2[$key];
                
                if ($value2 != 0) {
                    $percentChange = (($value1 - $value2) / abs($value2)) * 100;
                    $differences[$key] = [
                        'absolute' => $value1 - $value2,
                        'percent' => $percentChange,
                    ];
                }
            }
        }
        
        return $differences;
    }

    /**
     * Get date range based on period type
     */
    private function getDateRange($period)
    {
        $today = now();
        
        switch ($period) {
            case 'month':
                return [
                    'start' => $today->copy()->startOfMonth()->toDateString(),
                    'end' => $today->copy()->endOfMonth()->toDateString(),
                    'label' => $today->format('F Y'),
                ];
            case 'quarter':
                return [
                    'start' => $today->copy()->startOfQuarter()->toDateString(),
                    'end' => $today->copy()->endOfQuarter()->toDateString(),
                    'label' => 'Q' . $today->quarter . ' ' . $today->year,
                ];
            case 'year':
            default:
                return [
                    'start' => $today->copy()->startOfYear()->toDateString(),
                    'end' => $today->copy()->endOfYear()->toDateString(),
                    'label' => $today->year,
                ];
        }
    }

    /**
     * Get previous period date range
     */
    private function getPreviousDateRange($period)
    {
        $today = now();
        
        switch ($period) {
            case 'month':
                $previous = $today->copy()->subMonth();
                return [
                    'start' => $previous->startOfMonth()->toDateString(),
                    'end' => $previous->endOfMonth()->toDateString(),
                    'label' => $previous->format('F Y'),
                ];
            case 'quarter':
                $previous = $today->copy()->subQuarter();
                return [
                    'start' => $previous->startOfQuarter()->toDateString(),
                    'end' => $previous->endOfQuarter()->toDateString(),
                    'label' => 'Q' . $previous->quarter . ' ' . $previous->year,
                ];
            case 'year':
            default:
                $previous = $today->copy()->subYear();
                return [
                    'start' => $previous->startOfYear()->toDateString(),
                    'end' => $previous->endOfYear()->toDateString(),
                    'label' => $previous->year,
                ];
        }
    }
}
