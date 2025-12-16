<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\PoultryBatch;
use App\Models\DailyProductionRecord;
use App\Models\EggCollection;
use App\Models\PoultryOrder;
use App\Models\PoultryInvoice;
use App\Models\FeedIssuance;
use App\Models\PoultryHealthRecord;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    /**
     * Display comprehensive analytics dashboard
     */
    public function index()
    {
        $data = [
            'kpis' => $this->getKPIs(),
            'performanceMetrics' => $this->getPerformanceMetrics(),
            'mortalityTrend' => $this->getMortalityTrend(),
            'fcrTrend' => $this->getFCRTrend(),
            'eggProductionTrend' => $this->getEggProductionTrend(),
            'revenueTrend' => $this->getRevenueTrend(),
            'topPerformingBatches' => $this->getTopPerformingBatches(),
            'lowestPerformingBatches' => $this->getLowestPerformingBatches(),
            'batchStatusDistribution' => $this->getBatchStatusDistribution(),
            'batchTypeDistribution' => $this->getBatchTypeDistribution(),
            'feedConsumptionTrend' => $this->getFeedConsumptionTrend(),
            'healthMetrics' => $this->getHealthMetrics(),
            'productionEfficiency' => $this->getProductionEfficiency(),
            'recentHealthRecords' => $this->getRecentHealthRecords(),
            'alerts' => $this->getAnalyticsAlerts(),
            'housePerformance' => $this->getHousePerformance(),
            'costAnalysis' => $this->getCostAnalysis(),
            'profitabilityMetrics' => $this->getProfitabilityMetrics(),
        ];

        return view('poultry.analytics.index', $data);
    }

    /**
     * Get Key Performance Indicators
     */
    private function getKPIs()
    {
        $activeBatches = PoultryBatch::where('status', 'active')->count();
        $totalBirds = PoultryBatch::where('status', 'active')->sum('current_quantity');
        
        // Average mortality rate (last 30 days)
        $mortalityRate = $this->calculateAverageMortalityRate(30);
        $previousMortalityRate = $this->calculateAverageMortalityRate(60, 30);
        $mortalityChange = $previousMortalityRate > 0 ? 
            (($mortalityRate - $previousMortalityRate) / $previousMortalityRate) * 100 : 0;
        
        // Average FCR (last 30 days)
        $avgFCR = $this->calculateAverageFCR(30);
        $previousFCR = $this->calculateAverageFCR(60, 30);
        $fcrChange = $previousFCR > 0 ? 
            (($avgFCR - $previousFCR) / $previousFCR) * 100 : 0;
        
        // Egg production rate (last 7 days)
        $eggProductionRate = $this->calculateEggProductionRate(7);
        $previousEggRate = $this->calculateEggProductionRate(14, 7);
        $eggRateChange = $previousEggRate > 0 ? 
            (($eggProductionRate - $previousEggRate) / $previousEggRate) * 100 : 0;
        
        // Total revenue (current month)
        $monthlyRevenue = PoultryInvoice::whereMonth('invoice_date', now()->month)
            ->whereYear('invoice_date', now()->year)
            ->sum('total_amount');
        
        $previousMonthRevenue = PoultryInvoice::whereMonth('invoice_date', now()->subMonth()->month)
            ->whereYear('invoice_date', now()->subMonth()->year)
            ->sum('total_amount');
        
        $revenueChange = $previousMonthRevenue > 0 ? 
            (($monthlyRevenue - $previousMonthRevenue) / $previousMonthRevenue) * 100 : 0;

        // Additional KPIs
        $totalEggsCollected = EggCollection::whereMonth('collection_date', now()->month)
            ->sum('total_eggs_collected');
        
        $avgBirdWeight = DailyProductionRecord::where('record_date', '>=', now()->subDays(7))
            ->avg('average_weight_grams');
        
        $totalFeedConsumed = FeedIssuance::whereMonth('issuance_date', now()->month)
            ->sum('quantity_kg');

        return [
            'active_batches' => $activeBatches,
            'total_birds' => $totalBirds,
            'mortality_rate' => round($mortalityRate, 2),
            'mortality_change' => round($mortalityChange, 1),
            'avg_fcr' => round($avgFCR, 2),
            'fcr_change' => round($fcrChange, 1),
            'egg_production_rate' => round($eggProductionRate, 2),
            'egg_rate_change' => round($eggRateChange, 1),
            'monthly_revenue' => $monthlyRevenue,
            'revenue_change' => round($revenueChange, 1),
            'total_eggs_collected' => $totalEggsCollected,
            'avg_bird_weight' => round($avgBirdWeight ?? 0, 0),
            'total_feed_consumed' => round($totalFeedConsumed, 0),
        ];
    }

    /**
     * Get performance metrics
     */
    private function getPerformanceMetrics()
    {
        $activeBatches = PoultryBatch::where('status', 'active')->get();
        
        $totalInitialBirds = $activeBatches->sum('initial_quantity');
        $totalCurrentBirds = $activeBatches->sum('current_quantity');
        $survivalRate = $totalInitialBirds > 0 ? 
            ($totalCurrentBirds / $totalInitialBirds) * 100 : 0;

        $layerBatches = $activeBatches->where('batch_type', 'layer');
        $broilerBatches = $activeBatches->where('batch_type', 'broiler');

        return [
            'survival_rate' => round($survivalRate, 2),
            'layer_count' => $layerBatches->count(),
            'broiler_count' => $broilerBatches->count(),
            'layer_birds' => $layerBatches->sum('current_quantity'),
            'broiler_birds' => $broilerBatches->sum('current_quantity'),
        ];
    }

    /**
     * Get mortality trend data
     */
    private function getMortalityTrend($days = 30)
    {
        $data = [];
        
        for ($i = $days; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            
            $records = DailyProductionRecord::whereDate('record_date', $date)->get();
            $totalMortality = $records->sum('mortality_count');
            $totalBirds = $records->sum('bird_count');
            
            $rate = $totalBirds > 0 ? ($totalMortality / $totalBirds) * 100 : 0;
            
            $data['labels'][] = Carbon::parse($date)->format('M d');
            $data['data'][] = round($rate, 2);
            $data['count'][] = $totalMortality;
        }

        return $data;
    }

    /**
     * Get FCR trend data
     */
    private function getFCRTrend($days = 30)
    {
        $data = [];
        $startDate = now()->subDays($days);
        
        $batches = PoultryBatch::where('batch_type', 'broiler')
            ->where('placement_date', '>=', $startDate)
            ->get();

        foreach ($batches as $batch) {
            $fcr = $this->calculateBatchFCR($batch);
            if ($fcr > 0 && $fcr < 10) {
                $data['labels'][] = 'Batch ' . $batch->batch_number;
                $data['data'][] = round($fcr, 2);
            }
        }

        return $data;
    }

    /**
     * Get egg production trend
     */
    private function getEggProductionTrend($days = 30)
    {
        $data = ['labels' => [], 'data' => [], 'rate' => []];
        
        for ($i = $days; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            
            $totalEggs = EggCollection::whereDate('collection_date', $date)
                ->sum('total_eggs_collected');
            
            $layerBatches = PoultryBatch::where('batch_type', 'layer')
                ->where('status', 'active')
                ->whereDate('placement_date', '<=', $date)
                ->sum('current_quantity');
            
            $productionRate = $layerBatches > 0 ? ($totalEggs / $layerBatches) * 100 : 0;
            
            $data['labels'][] = Carbon::parse($date)->format('M d');
            $data['data'][] = $totalEggs;
            $data['rate'][] = round($productionRate, 2);
        }

        return $data;
    }

    /**
     * Get revenue trend
     */
    private function getRevenueTrend($days = 30)
    {
        $data = ['labels' => [], 'revenue' => [], 'costs' => [], 'profit' => []];
        
        for ($i = $days; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            
            $revenue = PoultryInvoice::whereDate('invoice_date', $date)->sum('total_amount');
            
            $feedCost = FeedIssuance::whereDate('issuance_date', $date)->sum('total_cost');
            $healthCost = PoultryHealthRecord::whereDate('record_date', $date)->sum('treatment_cost');
            
            $totalCost = $feedCost + $healthCost;
            $profit = $revenue - $totalCost;
            
            $data['labels'][] = Carbon::parse($date)->format('M d');
            $data['revenue'][] = round($revenue, 2);
            $data['costs'][] = round($totalCost, 2);
            $data['profit'][] = round($profit, 2);
        }

        return $data;
    }

    /**
     * Get feed consumption trend
     */
    private function getFeedConsumptionTrend($days = 30)
    {
        $data = ['labels' => [], 'consumption' => [], 'cost' => []];
        
        for ($i = $days; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            
            $feedIssuances = FeedIssuance::whereDate('issuance_date', $date)->get();
            $totalQuantity = $feedIssuances->sum('quantity_kg');
            $totalCost = $feedIssuances->sum('total_cost');
            
            $data['labels'][] = Carbon::parse($date)->format('M d');
            $data['consumption'][] = round($totalQuantity, 2);
            $data['cost'][] = round($totalCost, 2);
        }

        return $data;
    }

    /**
     * Get top performing batches
     */
    private function getTopPerformingBatches($limit = 5)
    {
        return PoultryBatch::where('status', 'active')
            ->with(['house', 'cycle'])
            ->get()
            ->map(function ($batch) {
                $fcr = $this->calculateBatchFCR($batch);
                $mortalityRate = $this->calculateBatchMortalityRate($batch);
                
                return [
                    'batch' => $batch,
                    'fcr' => $fcr,
                    'mortality_rate' => $mortalityRate,
                    'age_days' => $batch->placement_date ? 
                        Carbon::parse($batch->placement_date)->diffInDays(now()) : 0,
                ];
            })
            ->sortBy('fcr')
            ->take($limit);
    }

    /**
     * Get lowest performing batches
     */
    private function getLowestPerformingBatches($limit = 5)
    {
        return PoultryBatch::where('status', 'active')
            ->with(['house', 'cycle'])
            ->get()
            ->map(function ($batch) {
                $fcr = $this->calculateBatchFCR($batch);
                $mortalityRate = $this->calculateBatchMortalityRate($batch);
                
                return [
                    'batch' => $batch,
                    'fcr' => $fcr,
                    'mortality_rate' => $mortalityRate,
                    'age_days' => $batch->placement_date ? 
                        Carbon::parse($batch->placement_date)->diffInDays(now()) : 0,
                ];
            })
            ->filter(function ($item) {
                return $item['fcr'] > 0;
            })
            ->sortByDesc('mortality_rate')
            ->take($limit);
    }

    /**
     * Get batch status distribution
     */
    private function getBatchStatusDistribution()
    {
        $distribution = PoultryBatch::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get();

        $data = [
            'labels' => [],
            'data' => [],
            'colors' => [
                'active' => '#28a745',
                'completed' => '#17a2b8',
                'terminated' => '#dc3545',
            ],
        ];

        foreach ($distribution as $item) {
            $data['labels'][] = ucfirst($item->status);
            $data['data'][] = $item->count;
        }

        return $data;
    }

    /**
     * Get batch type distribution
     */
    private function getBatchTypeDistribution()
    {
        $distribution = PoultryBatch::where('status', 'active')
            ->selectRaw('batch_type, COUNT(*) as count, SUM(current_quantity) as total_birds')
            ->groupBy('batch_type')
            ->get();

        return [
            'labels' => $distribution->pluck('batch_type')->map(fn($t) => ucfirst($t))->toArray(),
            'batches' => $distribution->pluck('count')->toArray(),
            'birds' => $distribution->pluck('total_birds')->toArray(),
        ];
    }

    /**
     * Get health metrics
     */
    private function getHealthMetrics()
    {
        $recentRecords = PoultryHealthRecord::where('record_date', '>=', now()->subDays(30))->get();
        
        $totalTreatments = $recentRecords->count();
        $totalCost = $recentRecords->sum('treatment_cost');
        $avgCostPerTreatment = $totalTreatments > 0 ? $totalCost / $totalTreatments : 0;
        
        $diseaseDistribution = $recentRecords->groupBy('disease_diagnosed')
            ->map(fn($group) => $group->count())
            ->sortDesc()
            ->take(5);

        return [
            'total_treatments' => $totalTreatments,
            'total_cost' => round($totalCost, 2),
            'avg_cost_per_treatment' => round($avgCostPerTreatment, 2),
            'disease_distribution' => $diseaseDistribution,
        ];
    }

    /**
     * Get production efficiency
     */
    private function getProductionEfficiency()
    {
        $activeBatches = PoultryBatch::where('status', 'active')->get();
        
        $efficiencyMetrics = [];
        
        foreach ($activeBatches as $batch) {
            $fcr = $this->calculateBatchFCR($batch);
            $mortalityRate = $this->calculateBatchMortalityRate($batch);
            
            // Calculate efficiency score (0-100)
            $fcrScore = $fcr > 0 && $fcr < 10 ? max(0, 100 - ($fcr - 1.5) * 50) : 0;
            $mortalityScore = max(0, 100 - $mortalityRate * 10);
            $efficiencyScore = ($fcrScore + $mortalityScore) / 2;
            
            $efficiencyMetrics[] = [
                'batch_number' => $batch->batch_number,
                'efficiency_score' => round($efficiencyScore, 1),
                'fcr' => round($fcr, 2),
                'mortality_rate' => round($mortalityRate, 2),
            ];
        }
        
        usort($efficiencyMetrics, fn($a, $b) => $b['efficiency_score'] <=> $a['efficiency_score']);
        
        return array_slice($efficiencyMetrics, 0, 10);
    }

    /**
     * Get recent health records
     */
    private function getRecentHealthRecords($limit = 5)
    {
        return PoultryHealthRecord::with('batch')
            ->orderBy('record_date', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get analytics alerts
     */
    private function getAnalyticsAlerts()
    {
        $alerts = [];
        
        // High mortality alert
        $avgMortality = $this->calculateAverageMortalityRate(7);
        if ($avgMortality > 5) {
            $alerts[] = [
                'type' => 'danger',
                'icon' => 'fa-exclamation-triangle',
                'title' => 'High Mortality Rate Alert',
                'message' => "Current mortality rate of {$avgMortality}% exceeds the recommended threshold of 5%.",
            ];
        }
        
        // Poor FCR alert
        $avgFCR = $this->calculateAverageFCR(7);
        if ($avgFCR > 2.2) {
            $alerts[] = [
                'type' => 'warning',
                'icon' => 'fa-balance-scale',
                'title' => 'Feed Efficiency Alert',
                'message' => "Average FCR of {$avgFCR} is above optimal range. Consider reviewing feed management.",
            ];
        }
        
        // Low egg production alert
        $eggRate = $this->calculateEggProductionRate(7);
        if ($eggRate < 70 && $eggRate > 0) {
            $alerts[] = [
                'type' => 'warning',
                'icon' => 'fa-egg',
                'title' => 'Low Egg Production',
                'message' => "Egg production rate of {$eggRate}% is below target. Check layer health and nutrition.",
            ];
        }
        
        // Positive performance
        if ($avgMortality < 3 && $avgFCR < 1.9 && $avgFCR > 0) {
            $alerts[] = [
                'type' => 'success',
                'icon' => 'fa-check-circle',
                'title' => 'Excellent Performance',
                'message' => 'Outstanding flock performance! Low mortality and excellent feed conversion.',
            ];
        }
        
        return $alerts;
    }

    /**
     * Get house performance
     */
    private function getHousePerformance()
    {
        return PoultryBatch::where('status', 'active')
            ->with('house')
            ->get()
            ->groupBy('house_id')
            ->map(function ($batches, $houseId) {
                $house = $batches->first()->house;
                $totalBirds = $batches->sum('current_quantity');
                $avgFCR = 0;
                $avgMortality = 0;
                $count = 0;
                
                foreach ($batches as $batch) {
                    $fcr = $this->calculateBatchFCR($batch);
                    $mortality = $this->calculateBatchMortalityRate($batch);
                    if ($fcr > 0 && $fcr < 10) {
                        $avgFCR += $fcr;
                        $avgMortality += $mortality;
                        $count++;
                    }
                }
                
                return [
                    'house_name' => $house->name ?? 'Unknown',
                    'total_birds' => $totalBirds,
                    'batch_count' => $batches->count(),
                    'avg_fcr' => $count > 0 ? round($avgFCR / $count, 2) : 0,
                    'avg_mortality' => $count > 0 ? round($avgMortality / $count, 2) : 0,
                ];
            })
            ->sortByDesc('total_birds')
            ->values();
    }

    /**
     * Get cost analysis
     */
    private function getCostAnalysis()
    {
        $feedCost = FeedIssuance::whereMonth('issuance_date', now()->month)->sum('total_cost');
        $healthCost = PoultryHealthRecord::whereMonth('record_date', now()->month)->sum('treatment_cost');
        
        $totalCost = $feedCost + $healthCost;
        
        return [
            'feed_cost' => round($feedCost, 2),
            'health_cost' => round($healthCost, 2),
            'total_cost' => round($totalCost, 2),
            'feed_percentage' => $totalCost > 0 ? round(($feedCost / $totalCost) * 100, 1) : 0,
            'health_percentage' => $totalCost > 0 ? round(($healthCost / $totalCost) * 100, 1) : 0,
        ];
    }

    /**
     * Get profitability metrics
     */
    private function getProfitabilityMetrics()
    {
        $revenue = PoultryInvoice::whereMonth('invoice_date', now()->month)->sum('total_amount');
        $costs = FeedIssuance::whereMonth('issuance_date', now()->month)->sum('total_cost') +
                 PoultryHealthRecord::whereMonth('record_date', now()->month)->sum('treatment_cost');
        
        $profit = $revenue - $costs;
        $profitMargin = $revenue > 0 ? ($profit / $revenue) * 100 : 0;
        
        return [
            'revenue' => round($revenue, 2),
            'costs' => round($costs, 2),
            'profit' => round($profit, 2),
            'profit_margin' => round($profitMargin, 1),
        ];
    }

    /**
     * Calculate average mortality rate
     */
    private function calculateAverageMortalityRate($days, $offset = 0)
    {
        $records = DailyProductionRecord::where('record_date', '>=', now()->subDays($days + $offset))
            ->where('record_date', '<=', now()->subDays($offset))
            ->get();
        $totalBirds = $records->sum('bird_count');
        $totalMortality = $records->sum('mortality_count');
        
        return $totalBirds > 0 ? ($totalMortality / $totalBirds) * 100 : 0;
    }

    /**
     * Calculate average FCR
     */
    private function calculateAverageFCR($days, $offset = 0)
    {
        $batches = PoultryBatch::where('batch_type', 'broiler')
            ->where('placement_date', '>=', now()->subDays($days + $offset))
            ->where('placement_date', '<=', now()->subDays($offset))
            ->get();

        $totalFCR = 0;
        $count = 0;

        foreach ($batches as $batch) {
            $fcr = $this->calculateBatchFCR($batch);
            if ($fcr > 0 && $fcr < 10) {
                $totalFCR += $fcr;
                $count++;
            }
        }

        return $count > 0 ? $totalFCR / $count : 0;
    }

    /**
     * Calculate egg production rate
     */
    private function calculateEggProductionRate($days, $offset = 0)
    {
        $totalEggs = EggCollection::where('collection_date', '>=', now()->subDays($days + $offset))
            ->where('collection_date', '<=', now()->subDays($offset))
            ->sum('total_eggs_collected');
        
        $avgLayerBirds = PoultryBatch::where('batch_type', 'layer')
            ->where('status', 'active')
            ->avg('current_quantity') * $days;

        return $avgLayerBirds > 0 ? ($totalEggs / $avgLayerBirds) * 100 : 0;
    }

    /**
     * Calculate batch FCR
     */
    private function calculateBatchFCR($batch)
    {
        $totalFeed = FeedIssuance::where('batch_id', $batch->id)->sum('quantity_kg');
        
        $records = DailyProductionRecord::where('batch_id', $batch->id)
            ->orderBy('record_date', 'desc')
            ->first();
        
        $currentWeight = $records ? ($records->average_weight_grams / 1000) * $batch->current_quantity : 0;
        $initialWeight = $batch->initial_quantity * 0.045;
        $weightGain = $currentWeight - $initialWeight;

        return $weightGain > 0 ? $totalFeed / $weightGain : 0;
    }

    /**
     * Calculate batch mortality rate
     */
    private function calculateBatchMortalityRate($batch)
    {
        $totalMortality = DailyProductionRecord::where('batch_id', $batch->id)
            ->sum('mortality_count');
        
        return $batch->initial_quantity > 0 ? 
            ($totalMortality / $batch->initial_quantity) * 100 : 0;
    }

    /**
     * Production analytics page
     */
    public function production()
    {
        $data = [
            'mortalityAnalysis' => $this->getMortalityAnalysis(),
            'fcrAnalysis' => $this->getFCRAnalysis(),
            'growthAnalysis' => $this->getGrowthAnalysis(),
            'feedEfficiency' => $this->getFeedEfficiencyAnalysis(),
        ];

        return view('poultry.analytics.production', $data);
    }

    /**
     * Sales analytics page  
     */
    public function sales()
    {
        $data = [
            'salesOverview' => $this->getSalesOverview(),
            'customerAnalysis' => $this->getCustomerAnalysis(),
            'productPerformance' => $this->getProductPerformance(),
            'paymentAnalysis' => $this->getPaymentAnalysis(),
        ];

        return view('poultry.analytics.sales', $data);
    }

    /**
     * Financial KPIs page
     */
    public function financial()
    {
        $data = [
            'profitabilityByBatch' => $this->getProfitabilityByBatch(),
            'costBreakdown' => $this->getCostBreakdown(),
            'revenueVsExpenses' => $this->getRevenueVsExpenses(),
            'cashFlowTrend' => $this->getCashFlowTrend(),
        ];

        return view('poultry.analytics.financial', $data);
    }

    // Additional helper methods for detailed analytics...
    
    private function getMortalityAnalysis()
    {
        return [
            'by_age' => [],
            'by_cause' => [],
            'trends' => [],
        ];
    }

    private function getFCRAnalysis()
    {
        return [
            'by_feed_type' => [],
            'by_batch' => [],
            'industry_comparison' => [],
        ];
    }

    private function getGrowthAnalysis()
    {
        return [
            'weight_gain_trend' => [],
            'target_vs_actual' => [],
        ];
    }

    private function getFeedEfficiencyAnalysis()
    {
        return [
            'consumption_trend' => [],
            'waste_analysis' => [],
        ];
    }

    private function getSalesOverview()
    {
        return [
            'total_sales' => 0,
            'growth_rate' => 0,
        ];
    }

    private function getCustomerAnalysis()
    {
        return [
            'top_customers' => [],
            'payment_behavior' => [],
        ];
    }

    private function getProductPerformance()
    {
        return [
            'eggs_vs_meat' => [],
            'pricing_analysis' => [],
        ];
    }

    private function getPaymentAnalysis()
    {
        return [
            'collection_rate' => 0,
            'aging_analysis' => [],
        ];
    }

    private function getProfitabilityByBatch()
    {
        return [];
    }

    private function getCostBreakdown()
    {
        return [
            'feed' => 0,
            'health' => 0,
            'labor' => 0,
            'utilities' => 0,
        ];
    }

    private function getRevenueVsExpenses()
    {
        return [];
    }

    private function getCashFlowTrend()
    {
        return [];
    }
}
