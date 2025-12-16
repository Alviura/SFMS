<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\PoultryBatch;
use App\Models\PoultryFarm;
use App\Models\DailyProductionRecord;
use App\Models\EggCollection;
use App\Models\FeedIssuance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProductionAnalyticsController extends Controller
{
    /**
     * Production analytics dashboard
     */
    public function index()
    {
        $farms = PoultryFarm::active()->get();
        
        // Overview stats
        $stats = [
            'active_batches' => PoultryBatch::where('status', 'active')->count(),
            'total_birds' => PoultryBatch::where('status', 'active')->sum('current_quantity'),
            'avg_mortality' => $this->getAverageMortalityRate(),
            'avg_fcr' => $this->getAverageFCR(),
        ];
        
        return view('poultry.analytics.production.index', compact('farms', 'stats'));
    }

    /**
     * Batch performance analysis
     */
    public function batchPerformance(Request $request)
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
        
        $batches = $query->latest('placement_date')->paginate(20);
        
        // Calculate performance metrics for each batch
        $batchMetrics = $batches->map(function($batch) {
            return [
                'batch' => $batch,
                'age' => $batch->current_age,
                'mortality_rate' => $batch->calculateMortalityRate(),
                'fcr' => $batch->getAverageFCR() ?? 0,
                'daily_gain' => $this->calculateDailyGain($batch),
                'feed_consumed' => FeedIssuance::where('batch_id', $batch->id)->sum('quantity'),
                'eggs_collected' => EggCollection::where('batch_id', $batch->id)->sum('total_eggs_collected'),
            ];
        });
        
        $farms = PoultryFarm::active()->get();
        
        return view('poultry.analytics.production.batch-performance', compact(
            'batchMetrics',
            'batches',
            'farms'
        ));
    }

    /**
     * Mortality analysis
     */
    public function mortalityAnalysis(Request $request)
    {
        $startDate = $request->input('start_date', now()->subMonths(3)->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));
        
        // Daily mortality trend
        $dailyMortality = DailyProductionRecord::selectRaw('DATE(record_date) as date, SUM(mortality_count) as total')
            ->whereBetween('record_date', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        
        // Batch-level mortality
        $batchMortality = PoultryBatch::with('farm')
            ->selectRaw('poultry_batches.*, (initial_quantity - current_quantity) as total_mortality')
            ->where('status', '!=', 'planned')
            ->orderByRaw('(initial_quantity - current_quantity) / initial_quantity DESC')
            ->limit(10)
            ->get();
        
        // Mortality by cause
        $mortalityCauses = DailyProductionRecord::select('mortality_reason', DB::raw('SUM(mortality_count) as total'))
            ->whereBetween('record_date', [$startDate, $endDate])
            ->whereNotNull('mortality_reason')
            ->groupBy('mortality_reason')
            ->orderByDesc('total')
            ->get();
        
        // Average by farm
        $farmMortality = PoultryBatch::select('farm_id', DB::raw('AVG((initial_quantity - current_quantity) / initial_quantity * 100) as avg_rate'))
            ->where('status', '!=', 'planned')
            ->groupBy('farm_id')
            ->with('farm')
            ->get();
        
        return view('poultry.analytics.production.mortality-analysis', compact(
            'dailyMortality',
            'batchMortality',
            'mortalityCauses',
            'farmMortality',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Feed efficiency analysis
     */
    public function feedEfficiency(Request $request)
    {
        $batches = PoultryBatch::with(['farm', 'feedIssuances'])
            ->where('status', '!=', 'planned')
            ->get();
        
        // Calculate FCR for each batch
        $fcrData = $batches->map(function($batch) {
            $fcr = $batch->getAverageFCR();
            $totalFeed = $batch->feedIssuances->sum('quantity');
            
            return [
                'batch' => $batch,
                'fcr' => $fcr ?? 0,
                'total_feed' => $totalFeed,
                'feed_cost' => $batch->batchCost->feed_cost ?? 0,
            ];
        })->filter(function($item) {
            return $item['fcr'] > 0;
        })->sortBy('fcr');
        
        // Best and worst performers
        $bestPerformers = $fcrData->take(5);
        $worstPerformers = $fcrData->reverse()->take(5);
        
        // Monthly trends
        $monthlyFCR = $batches->groupBy(function($batch) {
            return $batch->placement_date->format('Y-m');
        })->map(function($monthBatches) {
            $avgFCR = $monthBatches->avg(function($batch) {
                return $batch->getAverageFCR();
            });
            return [
                'avg_fcr' => $avgFCR ?? 0,
                'batches' => $monthBatches->count(),
            ];
        })->sortKeys();
        
        return view('poultry.analytics.production.feed-efficiency', compact(
            'fcrData',
            'bestPerformers',
            'worstPerformers',
            'monthlyFCR'
        ));
    }

    /**
     * Production trends over time
     */
    public function productionTrends(Request $request)
    {
        $months = $request->input('months', 6);
        $startDate = now()->subMonths($months);
        
        // Egg production trends
        $eggTrends = EggCollection::selectRaw('DATE_FORMAT(collection_date, "%Y-%m") as month, SUM(total_eggs_collected) as total')
            ->where('collection_date', '>=', $startDate)
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        
        // Bird population trends
        $populationTrends = PoultryBatch::selectRaw('DATE_FORMAT(placement_date, "%Y-%m") as month, SUM(initial_quantity) as total')
            ->where('placement_date', '>=', $startDate)
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        
        // Feed consumption trends
        $feedTrends = FeedIssuance::selectRaw('DATE_FORMAT(issuance_date, "%Y-%m") as month, SUM(quantity) as total')
            ->where('issuance_date', '>=', $startDate)
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        
        return view('poultry.analytics.production.trends', compact(
            'eggTrends',
            'populationTrends',
            'feedTrends',
            'months'
        ));
    }

    /**
     * Calculate average mortality rate across active batches
     */
    protected function getAverageMortalityRate()
    {
        $batches = PoultryBatch::where('status', 'active')->get();
        
        if ($batches->isEmpty()) {
            return 0;
        }
        
        $totalMortality = $batches->sum(function($batch) {
            return $batch->calculateMortalityRate();
        });
        
        return round($totalMortality / $batches->count(), 2);
    }

    /**
     * Calculate average FCR across active batches
     */
    protected function getAverageFCR()
    {
        $batches = PoultryBatch::where('status', 'active')->get();
        
        if ($batches->isEmpty()) {
            return 0;
        }
        
        $totalFCR = $batches->sum(function($batch) {
            return $batch->getAverageFCR() ?? 0;
        });
        
        $count = $batches->filter(function($batch) {
            return $batch->getAverageFCR() !== null;
        })->count();
        
        return $count > 0 ? round($totalFCR / $count, 2) : 0;
    }

    /**
     * Calculate daily weight gain
     */
    protected function calculateDailyGain($batch)
    {
        if ($batch->current_age == 0) {
            return 0;
        }
        
        // Assuming average broiler target weight is around 2.5kg at 35 days
        // This is a simplified calculation - you'd use actual weight records
        $estimatedWeight = ($batch->current_age / 35) * 2.5;
        $initialWeight = 0.04; // 40g chick weight
        
        return round(($estimatedWeight - $initialWeight) / $batch->current_age, 3);
    }
}
