<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Farm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportBuilderController extends Controller
{
    /**
     * Display report builder interface
     */
    public function index()
    {
        $farms = Farm::where('status', 'active')->get();
        $reportTypes = $this->getAvailableReportTypes();
        
        return view('poultry.reports.builder.index', compact('farms', 'reportTypes'));
    }

    /**
     * Generate custom report
     */
    public function generate(Request $request)
    {
        $request->validate([
            'report_type' => 'required|string',
            'date_from' => 'required|date',
            'date_to' => 'required|date|after_or_equal:date_from',
            'farm_id' => 'nullable|exists:farms,id',
        ]);

        $reportType = $request->report_type;
        $dateFrom = $request->date_from;
        $dateTo = $request->date_to;
        $farmId = $request->farm_id;

        $reportData = $this->generateReportData($reportType, $dateFrom, $dateTo, $farmId);
        $farms = Farm::where('status', 'active')->get();
        $reportTypes = $this->getAvailableReportTypes();

        return view('poultry.reports.builder.index', compact(
            'reportData', 'reportType', 'dateFrom', 'dateTo', 'farmId', 'farms', 'reportTypes'
        ));
    }

    /**
     * Get available report types
     */
    private function getAvailableReportTypes()
    {
        return [
            'batch_summary' => 'Batch Performance Summary',
            'financial_overview' => 'Financial Overview',
            'production_summary' => 'Production Summary',
            'cost_analysis' => 'Cost Analysis',
            'profitability' => 'Profitability Report',
        ];
    }

    /**
     * Generate report data based on type
     */
    private function generateReportData($reportType, $dateFrom, $dateTo, $farmId = null)
    {
        switch ($reportType) {
            case 'batch_summary':
                return $this->generateBatchSummary($dateFrom, $dateTo, $farmId);
            case 'financial_overview':
                return $this->generateFinancialOverview($dateFrom, $dateTo, $farmId);
            case 'production_summary':
                return $this->generateProductionSummary($dateFrom, $dateTo, $farmId);
            case 'cost_analysis':
                return $this->generateCostAnalysis($dateFrom, $dateTo, $farmId);
            case 'profitability':
                return $this->generateProfitabilityReport($dateFrom, $dateTo, $farmId);
            default:
                return [];
        }
    }

    /**
     * Generate batch summary report
     */
    private function generateBatchSummary($dateFrom, $dateTo, $farmId)
    {
        $query = Batch::with(['farm', 'productionRecords', 'feedIssuances', 'costs'])
            ->whereBetween('start_date', [$dateFrom, $dateTo]);

        if ($farmId) {
            $query->where('farm_id', $farmId);
        }

        $batches = $query->get();

        $summary = [];
        foreach ($batches as $batch) {
            $totalEggs = $batch->productionRecords->sum('eggs_collected');
            $totalFeedCost = $batch->feedIssuances->sum('cost');
            $totalCosts = $batch->costs->sum('amount');
            $revenue = $totalEggs * 0.15;
            $profit = $revenue - $totalCosts;

            $summary[] = [
                'batch_code' => $batch->batch_code,
                'farm' => $batch->farm->name,
                'type' => $batch->batch_type,
                'status' => $batch->status,
                'initial_birds' => $batch->initial_quantity,
                'current_birds' => $batch->initial_quantity - $batch->mortality_count,
                'mortality_rate' => $batch->initial_quantity > 0 ? ($batch->mortality_count / $batch->initial_quantity) * 100 : 0,
                'total_eggs' => $totalEggs,
                'total_costs' => $totalCosts,
                'revenue' => $revenue,
                'profit' => $profit,
                'profit_margin' => $revenue > 0 ? ($profit / $revenue) * 100 : 0,
            ];
        }

        return $summary;
    }

    /**
     * Generate financial overview report
     */
    private function generateFinancialOverview($dateFrom, $dateTo, $farmId)
    {
        $query = Batch::with(['costs', 'productionRecords'])
            ->whereBetween('start_date', [$dateFrom, $dateTo]);

        if ($farmId) {
            $query->where('farm_id', $farmId);
        }

        $batches = $query->get();

        $totalRevenue = 0;
        $totalCosts = 0;
        $costBreakdown = [];

        foreach ($batches as $batch) {
            $eggs = $batch->productionRecords->sum('eggs_collected');
            $totalRevenue += $eggs * 0.15;

            foreach ($batch->costs as $cost) {
                $totalCosts += $cost->amount;
                
                if (!isset($costBreakdown[$cost->cost_type])) {
                    $costBreakdown[$cost->cost_type] = 0;
                }
                $costBreakdown[$cost->cost_type] += $cost->amount;
            }
        }

        $profit = $totalRevenue - $totalCosts;
        $profitMargin = $totalRevenue > 0 ? ($profit / $totalRevenue) * 100 : 0;

        return [
            'total_revenue' => $totalRevenue,
            'total_costs' => $totalCosts,
            'profit' => $profit,
            'profit_margin' => $profitMargin,
            'cost_breakdown' => $costBreakdown,
            'batch_count' => $batches->count(),
        ];
    }

    /**
     * Generate production summary report
     */
    private function generateProductionSummary($dateFrom, $dateTo, $farmId)
    {
        $query = Batch::with(['productionRecords', 'feedIssuances'])
            ->whereBetween('start_date', [$dateFrom, $dateTo]);

        if ($farmId) {
            $query->where('farm_id', $farmId);
        }

        $batches = $query->get();

        $totalBirds = $batches->sum('initial_quantity');
        $totalMortality = $batches->sum('mortality_count');
        $totalEggs = $batches->sum(function($batch) {
            return $batch->productionRecords->sum('eggs_collected');
        });
        $totalFeed = $batches->sum(function($batch) {
            return $batch->feedIssuances->sum('quantity_kg');
        });

        return [
            'batch_count' => $batches->count(),
            'total_birds' => $totalBirds,
            'current_birds' => $totalBirds - $totalMortality,
            'total_mortality' => $totalMortality,
            'mortality_rate' => $totalBirds > 0 ? ($totalMortality / $totalBirds) * 100 : 0,
            'total_eggs' => $totalEggs,
            'avg_eggs_per_bird' => $totalBirds > 0 ? $totalEggs / $totalBirds : 0,
            'total_feed_kg' => $totalFeed,
            'avg_feed_per_bird' => $totalBirds > 0 ? $totalFeed / $totalBirds : 0,
        ];
    }

    /**
     * Generate cost analysis report
     */
    private function generateCostAnalysis($dateFrom, $dateTo, $farmId)
    {
        $query = Batch::with(['costs', 'feedIssuances'])
            ->whereBetween('start_date', [$dateFrom, $dateTo]);

        if ($farmId) {
            $query->where('farm_id', $farmId);
        }

        $batches = $query->get();
        $costByType = [];
        $totalCost = 0;

        foreach ($batches as $batch) {
            foreach ($batch->costs as $cost) {
                if (!isset($costByType[$cost->cost_type])) {
                    $costByType[$cost->cost_type] = 0;
                }
                $costByType[$cost->cost_type] += $cost->amount;
                $totalCost += $cost->amount;
            }
        }

        $costPercentages = [];
        foreach ($costByType as $type => $amount) {
            $costPercentages[$type] = $totalCost > 0 ? ($amount / $totalCost) * 100 : 0;
        }

        return [
            'total_cost' => $totalCost,
            'cost_by_type' => $costByType,
            'cost_percentages' => $costPercentages,
            'batch_count' => $batches->count(),
            'avg_cost_per_batch' => $batches->count() > 0 ? $totalCost / $batches->count() : 0,
        ];
    }

    /**
     * Generate profitability report
     */
    private function generateProfitabilityReport($dateFrom, $dateTo, $farmId)
    {
        $query = Batch::with(['farm', 'productionRecords', 'costs'])
            ->whereBetween('start_date', [$dateFrom, $dateTo]);

        if ($farmId) {
            $query->where('farm_id', $farmId);
        }

        $batches = $query->get();
        $farmProfitability = [];

        foreach ($batches as $batch) {
            $farmName = $batch->farm->name;
            $eggs = $batch->productionRecords->sum('eggs_collected');
            $revenue = $eggs * 0.15;
            $costs = $batch->costs->sum('amount');
            $profit = $revenue - $costs;

            if (!isset($farmProfitability[$farmName])) {
                $farmProfitability[$farmName] = [
                    'batches' => 0,
                    'revenue' => 0,
                    'costs' => 0,
                    'profit' => 0,
                ];
            }

            $farmProfitability[$farmName]['batches']++;
            $farmProfitability[$farmName]['revenue'] += $revenue;
            $farmProfitability[$farmName]['costs'] += $costs;
            $farmProfitability[$farmName]['profit'] += $profit;
        }

        foreach ($farmProfitability as $farm => &$data) {
            $data['profit_margin'] = $data['revenue'] > 0 ? ($data['profit'] / $data['revenue']) * 100 : 0;
            $data['avg_profit_per_batch'] = $data['batches'] > 0 ? $data['profit'] / $data['batches'] : 0;
        }

        return $farmProfitability;
    }
}
