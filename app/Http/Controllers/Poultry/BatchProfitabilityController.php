<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\PoultryBatch;
use App\Models\PoultryFarm;
use App\Services\CostAccountingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BatchProfitabilityController extends Controller
{
    protected CostAccountingService $costService;

    public function __construct(CostAccountingService $costService)
    {
        $this->costService = $costService;
    }

    /**
     * Display profitability dashboard
     */
    public function index(Request $request)
    {
        $query = PoultryBatch::with(['farm', 'house']);

        // Filters
        if ($request->has('farm_id')) {
            $query->where('farm_id', $request->farm_id);
        }

        if ($request->has('batch_type')) {
            $query->where('batch_type', $request->batch_type);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('start_date')) {
            $query->where('placement_date', '>=', $request->start_date);
        }

        if ($request->has('end_date')) {
            $query->where('placement_date', '<=', $request->end_date);
        }

        $batches = $query->latest('placement_date')->paginate(20);

        // Calculate profitability for each batch
        $batchesWithProfitability = $batches->map(function($batch) {
            $profitability = $this->costService->calculateProfitability($batch);
            $costs = $this->costService->calculateBatchCosts($batch);
            
            return [
                'batch' => $batch,
                'profitability' => $profitability,
                'costs' => $costs,
            ];
        });

        // Summary statistics
        $allBatches = $query->get();
        $summary = $this->costService->getBatchesCostSummary($allBatches);

        // Farms for filter
        $farms = PoultryFarm::active()->get();

        return view('poultry.profitability.index', compact(
            'batchesWithProfitability',
            'batches',
            'summary',
            'farms'
        ));
    }

    /**
     * Show detailed profitability for a batch
     */
    public function show(PoultryBatch $batch)
    {
        $batch->load(['farm', 'house', 'feedIssuances', 'eggCollections', 'costs']);

        // Get all profitability data
        $profitability = $this->costService->calculateProfitability($batch);
        $costs = $this->costService->calculateBatchCosts($batch);
        $costBreakdown = $this->costService->getCostBreakdown($batch);
        $performanceMetrics = $this->costService->calculatePerformanceMetrics($batch);
        $comparison = $this->costService->compareBatchPerformance($batch);

        // Timeline data for charts
        $costTimeline = $this->getCostTimeline($batch);
        $productionTimeline = $this->getProductionTimeline($batch);

        return view('poultry.profitability.show', compact(
            'batch',
            'profitability',
            'costs',
            'costBreakdown',
            'performanceMetrics',
            'comparison',
            'costTimeline',
            'productionTimeline'
        ));
    }

    /**
     * Compare multiple batches
     */
    public function compare(Request $request)
    {
        $batchIds = $request->input('batch_ids', []);
        
        if (empty($batchIds)) {
            return redirect()->route('poultry.profitability.index')
                ->with('error', 'Please select batches to compare.');
        }

        $batches = PoultryBatch::whereIn('id', $batchIds)
            ->with(['farm', 'house'])
            ->get();

        if ($batches->count() < 2) {
            return redirect()->route('poultry.profitability.index')
                ->with('error', 'Please select at least 2 batches to compare.');
        }

        // Get profitability data for each batch
        $comparisonData = $batches->map(function($batch) {
            return [
                'batch' => $batch,
                'profitability' => $this->costService->calculateProfitability($batch),
                'costs' => $this->costService->calculateBatchCosts($batch),
                'metrics' => $this->costService->calculatePerformanceMetrics($batch),
            ];
        });

        // Calculate averages
        $averages = $this->calculateAverages($comparisonData);

        return view('poultry.profitability.compare', compact(
            'comparisonData',
            'averages'
        ));
    }

    /**
     * Farm profitability summary
     */
    public function farmSummary(Request $request)
    {
        $farms = PoultryFarm::active()->with('batches')->get();

        $farmData = $farms->map(function($farm) use ($request) {
            $batches = $farm->batches();

            // Apply date filters
            if ($request->has('start_date')) {
                $batches->where('placement_date', '>=', $request->start_date);
            }
            if ($request->has('end_date')) {
                $batches->where('placement_date', '<=', $request->end_date);
            }

            $batchCollection = $batches->get();
            $summary = $this->costService->getBatchesCostSummary($batchCollection);

            return [
                'farm' => $farm,
                'summary' => $summary,
                'batch_count' => $batchCollection->count(),
            ];
        });

        // Overall summary
        $allBatches = PoultryBatch::when($request->has('start_date'), function($q) use ($request) {
            $q->where('placement_date', '>=', $request->start_date);
        })->when($request->has('end_date'), function($q) use ($request) {
            $q->where('placement_date', '<=', $request->end_date);
        })->get();

        $overallSummary = $this->costService->getBatchesCostSummary($allBatches);

        return view('poultry.profitability.farm-summary', compact(
            'farmData',
            'overallSummary'
        ));
    }

    /**
     * Top performers (most profitable batches)
     */
    public function topPerformers(Request $request)
    {
        $limit = $request->input('limit', 10);
        $batchType = $request->input('batch_type');

        $query = PoultryBatch::with(['farm', 'house'])
            ->where('status', 'completed');

        if ($batchType) {
            $query->where('batch_type', $batchType);
        }

        $batches = $query->get();

        // Calculate profitability and sort
        $rankedBatches = $batches->map(function($batch) {
            $profitability = $this->costService->calculateProfitability($batch);
            $metrics = $this->costService->calculatePerformanceMetrics($batch);

            return [
                'batch' => $batch,
                'profitability' => $profitability,
                'metrics' => $metrics,
                'score' => $this->calculatePerformanceScore($profitability, $metrics),
            ];
        })->sortByDesc('score')->take($limit);

        // Bottom performers
        $bottomPerformers = $batches->map(function($batch) {
            $profitability = $this->costService->calculateProfitability($batch);
            $metrics = $this->costService->calculatePerformanceMetrics($batch);

            return [
                'batch' => $batch,
                'profitability' => $profitability,
                'metrics' => $metrics,
                'score' => $this->calculatePerformanceScore($profitability, $metrics),
            ];
        })->sortBy('score')->take($limit);

        return view('poultry.profitability.top-performers', compact(
            'rankedBatches',
            'bottomPerformers'
        ));
    }

    /**
     * Get cost timeline for a batch
     */
    protected function getCostTimeline(PoultryBatch $batch): array
    {
        $timeline = [];

        // Group costs by week
        $costs = $batch->costs()
            ->orderBy('cost_date')
            ->get()
            ->groupBy(function($cost) {
                return $cost->cost_date->format('Y-W');
            });

        foreach ($costs as $week => $weekCosts) {
            $timeline[] = [
                'period' => $week,
                'total' => $weekCosts->sum('amount'),
                'by_type' => $weekCosts->groupBy('cost_type')->map(function($items) {
                    return $items->sum('amount');
                }),
            ];
        }

        return $timeline;
    }

    /**
     * Get production timeline for a batch
     */
    protected function getProductionTimeline(PoultryBatch $batch): array
    {
        $timeline = [];

        if ($batch->batch_type === 'layers') {
            // Egg production timeline
            $collections = $batch->eggCollections()
                ->orderBy('collection_date')
                ->get()
                ->groupBy(function($collection) {
                    return $collection->collection_date->format('Y-W');
                });

            foreach ($collections as $week => $weekCollections) {
                $timeline[] = [
                    'period' => $week,
                    'eggs' => $weekCollections->sum('total_eggs'),
                    'production_rate' => $weekCollections->avg('production_percentage'),
                ];
            }
        } else {
            // Weight gain timeline for broilers
            $records = $batch->productionRecords()
                ->orderBy('record_date')
                ->get();

            foreach ($records as $record) {
                $timeline[] = [
                    'date' => $record->record_date->format('Y-m-d'),
                    'weight' => $record->average_weight,
                    'mortality' => $record->mortality_count,
                ];
            }
        }

        return $timeline;
    }

    /**
     * Calculate performance score for ranking
     */
    protected function calculatePerformanceScore(array $profitability, array $metrics): float
    {
        // Weighted scoring: 40% ROI, 30% survival rate, 20% FCR, 10% efficiency
        $score = 0;

        $score += ($profitability['roi'] ?? 0) * 0.4;
        $score += ($metrics['survival_rate'] ?? 0) * 0.3;
        
        // FCR: lower is better, so invert
        $fcr = $metrics['fcr'] ?? 2.0;
        $fcrScore = $fcr > 0 ? (2.0 / $fcr) * 100 : 0;
        $score += $fcrScore * 0.2;
        
        $score += ($metrics['production_efficiency'] ?? 0) * 0.1;

        return $score;
    }

    /**
     * Calculate averages for comparison
     */
    protected function calculateAverages($comparisonData): array
    {
        $count = $comparisonData->count();

        if ($count == 0) {
            return [];
        }

        return [
            'roi' => $comparisonData->avg(fn($d) => $d['profitability']['roi']),
            'profit_margin' => $comparisonData->avg(fn($d) => $d['profitability']['profit_margin']),
            'total_cost' => $comparisonData->avg(fn($d) => $d['profitability']['total_cost']),
            'total_revenue' => $comparisonData->avg(fn($d) => $d['profitability']['total_revenue']),
            'survival_rate' => $comparisonData->avg(fn($d) => $d['metrics']['survival_rate']),
            'fcr' => $comparisonData->avg(fn($d) => $d['metrics']['fcr']),
            'cost_per_bird' => $comparisonData->avg(fn($d) => $d['metrics']['cost_per_bird']),
        ];
    }

    /**
     * Export profitability data
     */
    public function export(Request $request)
    {
        // This will be implemented in Phase 3.6
        return redirect()->back()->with('info', 'Export functionality coming soon.');
    }
}
