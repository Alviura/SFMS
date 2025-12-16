<?php

namespace App\Services;

use App\Models\PoultryBatch;
use App\Models\BatchCost;
use App\Models\FeedIssuance;
use App\Models\PoultryHealthRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class CostAccountingService
{
    /**
     * Calculate total costs for a batch
     */
    public function calculateBatchCosts(PoultryBatch $batch): array
    {
        return [
            'chick_cost' => $this->getChickCost($batch),
            'feed_cost' => $this->getFeedCost($batch),
            'medication_cost' => $this->getMedicationCost($batch),
            'labor_cost' => $this->getLaborCost($batch),
            'utilities_cost' => $this->getUtilitiesCost($batch),
            'overhead_cost' => $this->getOverheadCost($batch),
            'mortality_cost' => $this->getMortalityCost($batch),
            'other_costs' => $this->getOtherCosts($batch),
            'total_cost' => $this->getTotalCost($batch),
        ];
    }

    /**
     * Get chick purchase cost
     */
    protected function getChickCost(PoultryBatch $batch): float
    {
        return $batch->chick_cost ?? ($batch->initial_quantity * ($batch->chick_unit_cost ?? 0));
    }

    /**
     * Get total feed cost
     */
    protected function getFeedCost(PoultryBatch $batch): float
    {
        return FeedIssuance::where('batch_id', $batch->id)
            ->sum(DB::raw('quantity * unit_cost'));
    }

    /**
     * Get medication cost
     */
    protected function getMedicationCost(PoultryBatch $batch): float
    {
        return BatchCost::where('batch_id', $batch->id)
            ->where('cost_type', 'medication')
            ->sum('amount');
    }

    /**
     * Get labor cost
     */
    protected function getLaborCost(PoultryBatch $batch): float
    {
        return BatchCost::where('batch_id', $batch->id)
            ->where('cost_type', 'labor')
            ->sum('amount');
    }

    /**
     * Get utilities cost
     */
    protected function getUtilitiesCost(PoultryBatch $batch): float
    {
        return BatchCost::where('batch_id', $batch->id)
            ->where('cost_type', 'utilities')
            ->sum('amount');
    }

    /**
     * Get overhead cost
     */
    protected function getOverheadCost(PoultryBatch $batch): float
    {
        // Calculate overhead as percentage of direct costs
        $directCosts = $this->getChickCost($batch) + 
                      $this->getFeedCost($batch) + 
                      $this->getMedicationCost($batch);
        
        $overheadRate = config('poultry_accounts.cost_allocation.overhead_rate', 0.15);
        
        return $directCosts * $overheadRate;
    }

    /**
     * Get mortality cost (value of dead birds)
     */
    protected function getMortalityCost(PoultryBatch $batch): float
    {
        if (!$batch->mortality_count || $batch->mortality_count == 0) {
            return 0;
        }

        // Calculate average cost per bird
        $totalCosts = $this->getChickCost($batch) + 
                     $this->getFeedCost($batch) + 
                     $this->getMedicationCost($batch);
        
        $avgCostPerBird = $batch->initial_quantity > 0 
            ? $totalCosts / $batch->initial_quantity 
            : 0;

        return $avgCostPerBird * $batch->mortality_count;
    }

    /**
     * Get other costs
     */
    protected function getOtherCosts(PoultryBatch $batch): float
    {
        return BatchCost::where('batch_id', $batch->id)
            ->whereIn('cost_type', ['maintenance', 'transport', 'other'])
            ->sum('amount');
    }

    /**
     * Get total cost
     */
    public function getTotalCost(PoultryBatch $batch): float
    {
        $costs = $this->calculateBatchCosts($batch);
        
        return $costs['chick_cost'] +
               $costs['feed_cost'] +
               $costs['medication_cost'] +
               $costs['labor_cost'] +
               $costs['utilities_cost'] +
               $costs['overhead_cost'] +
               $costs['mortality_cost'] +
               $costs['other_costs'];
    }

    /**
     * Calculate cost per bird
     */
    public function getCostPerBird(PoultryBatch $batch): float
    {
        $survivingBirds = $batch->current_quantity ?? $batch->initial_quantity;
        
        if ($survivingBirds <= 0) {
            return 0;
        }

        return $this->getTotalCost($batch) / $survivingBirds;
    }

    /**
     * Calculate cost per kg (for broilers)
     */
    public function getCostPerKg(PoultryBatch $batch): float
    {
        if ($batch->batch_type !== 'broilers') {
            return 0;
        }

        $totalWeight = $this->getTotalLiveWeight($batch);
        
        if ($totalWeight <= 0) {
            return 0;
        }

        return $this->getTotalCost($batch) / $totalWeight;
    }

    /**
     * Calculate cost per dozen eggs (for layers)
     */
    public function getCostPerDozen(PoultryBatch $batch): float
    {
        if ($batch->batch_type !== 'layers') {
            return 0;
        }

        $totalEggs = $batch->eggCollections()->sum('total_eggs');
        $totalDozens = $totalEggs / 12;
        
        if ($totalDozens <= 0) {
            return 0;
        }

        return $this->getTotalCost($batch) / $totalDozens;
    }

    /**
     * Get total live weight
     */
    protected function getTotalLiveWeight(PoultryBatch $batch): float
    {
        $currentBirds = $batch->current_quantity ?? $batch->initial_quantity;
        $avgWeight = $batch->average_weight ?? 0;
        
        return $currentBirds * $avgWeight;
    }

    /**
     * Calculate Feed Conversion Ratio (FCR)
     */
    public function calculateFCR(PoultryBatch $batch): float
    {
        $totalFeedKg = FeedIssuance::where('batch_id', $batch->id)
            ->sum('quantity');
        
        if ($batch->batch_type === 'broilers') {
            $totalWeightGain = $this->getTotalLiveWeight($batch);
            
            if ($totalWeightGain <= 0) {
                return 0;
            }

            return $totalFeedKg / $totalWeightGain;
        } else {
            // For layers, FCR = Feed consumed / Eggs produced (in kg equivalent)
            $totalEggs = $batch->eggCollections()->sum('total_eggs');
            $eggWeightKg = ($totalEggs * 0.06); // Assume 60g per egg
            
            if ($eggWeightKg <= 0) {
                return 0;
            }

            return $totalFeedKg / $eggWeightKg;
        }
    }

    /**
     * Calculate profitability for a batch
     */
    public function calculateProfitability(PoultryBatch $batch): array
    {
        $totalCost = $this->getTotalCost($batch);
        $totalRevenue = $this->getTotalRevenue($batch);
        $grossProfit = $totalRevenue - $totalCost;
        $profitMargin = $totalRevenue > 0 ? ($grossProfit / $totalRevenue) * 100 : 0;
        $roi = $totalCost > 0 ? ($grossProfit / $totalCost) * 100 : 0;

        return [
            'total_cost' => $totalCost,
            'total_revenue' => $totalRevenue,
            'gross_profit' => $grossProfit,
            'profit_margin' => $profitMargin,
            'roi' => $roi,
            'status' => $grossProfit >= 0 ? 'profitable' : 'loss',
        ];
    }

    /**
     * Get total revenue from batch
     */
    protected function getTotalRevenue(PoultryBatch $batch): float
    {
        // Revenue from eggs (for layers)
        $eggRevenue = DB::table('poultry_invoices as i')
            ->join('poultry_orders as o', 'i.order_id', '=', 'o.id')
            ->join('order_items as oi', 'o.id', '=', 'oi.order_id')
            ->join('poultry_inventory as inv', 'oi.inventory_id', '=', 'inv.id')
            ->where('inv.item_type', 'eggs')
            ->whereExists(function($query) use ($batch) {
                $query->select(DB::raw(1))
                    ->from('egg_collections')
                    ->whereColumn('egg_collections.batch_id', '=', DB::raw($batch->id));
            })
            ->sum('i.total_amount');

        // Revenue from bird sales (for broilers or culled layers)
        $birdRevenue = DB::table('poultry_invoices as i')
            ->join('poultry_orders as o', 'i.order_id', '=', 'o.id')
            ->join('order_items as oi', 'o.id', '=', 'oi.order_id')
            ->join('poultry_inventory as inv', 'oi.inventory_id', '=', 'inv.id')
            ->whereIn('inv.item_type', ['meat', 'processed'])
            ->sum('i.total_amount');

        return $eggRevenue + $birdRevenue;
    }

    /**
     * Get cost breakdown by type
     */
    public function getCostBreakdown(PoultryBatch $batch): array
    {
        $costs = $this->calculateBatchCosts($batch);
        $totalCost = $costs['total_cost'];

        $breakdown = [];
        foreach ($costs as $type => $amount) {
            if ($type !== 'total_cost') {
                $breakdown[$type] = [
                    'amount' => $amount,
                    'percentage' => $totalCost > 0 ? ($amount / $totalCost) * 100 : 0,
                ];
            }
        }

        return $breakdown;
    }

    /**
     * Calculate performance metrics
     */
    public function calculatePerformanceMetrics(PoultryBatch $batch): array
    {
        return [
            'survival_rate' => $this->calculateSurvivalRate($batch),
            'fcr' => $this->calculateFCR($batch),
            'cost_per_bird' => $this->getCostPerBird($batch),
            'cost_per_kg' => $this->getCostPerKg($batch),
            'cost_per_dozen' => $this->getCostPerDozen($batch),
            'production_efficiency' => $this->calculateProductionEfficiency($batch),
        ];
    }

    /**
     * Calculate survival rate
     */
    protected function calculateSurvivalRate(PoultryBatch $batch): float
    {
        if ($batch->initial_quantity <= 0) {
            return 0;
        }

        $currentBirds = $batch->current_quantity ?? $batch->initial_quantity;
        return ($currentBirds / $batch->initial_quantity) * 100;
    }

    /**
     * Calculate production efficiency
     */
    protected function calculateProductionEfficiency(PoultryBatch $batch): float
    {
        if ($batch->batch_type === 'broilers') {
            // For broilers: Based on weight gain vs feed consumed
            $fcr = $this->calculateFCR($batch);
            $survivalRate = $this->calculateSurvivalRate($batch);
            
            // Ideal FCR for broilers is around 1.6-1.8
            $fcrEfficiency = $fcr > 0 ? (1.7 / $fcr) * 100 : 0;
            
            return ($fcrEfficiency + $survivalRate) / 2;
        } else {
            // For layers: Based on egg production rate
            $totalEggs = $batch->eggCollections()->sum('total_eggs');
            $days = $batch->start_date->diffInDays(now());
            $currentBirds = $batch->current_quantity ?? $batch->initial_quantity;
            
            if ($days <= 0 || $currentBirds <= 0) {
                return 0;
            }

            $eggsPerBirdPerDay = $totalEggs / ($currentBirds * $days);
            return $eggsPerBirdPerDay * 100; // As percentage
        }
    }

    /**
     * Compare batch performance with farm average
     */
    public function compareBatchPerformance(PoultryBatch $batch): array
    {
        $metrics = $this->calculatePerformanceMetrics($batch);
        
        // Get farm averages
        $farmBatches = PoultryBatch::where('farm_id', $batch->farm_id)
            ->where('batch_type', $batch->batch_type)
            ->where('id', '!=', $batch->id)
            ->where('status', 'completed')
            ->get();

        if ($farmBatches->isEmpty()) {
            return [
                'batch_metrics' => $metrics,
                'farm_average' => null,
                'comparison' => 'No data for comparison',
            ];
        }

        // Calculate farm averages
        $farmAverage = [
            'survival_rate' => $farmBatches->avg(function($b) {
                return $this->calculateSurvivalRate($b);
            }),
            'fcr' => $farmBatches->avg(function($b) {
                return $this->calculateFCR($b);
            }),
            'cost_per_bird' => $farmBatches->avg(function($b) {
                return $this->getCostPerBird($b);
            }),
        ];

        return [
            'batch_metrics' => $metrics,
            'farm_average' => $farmAverage,
            'comparison' => $this->generateComparison($metrics, $farmAverage),
        ];
    }

    /**
     * Generate comparison text
     */
    protected function generateComparison(array $batchMetrics, array $farmAverage): string
    {
        $comparisons = [];

        if (isset($batchMetrics['survival_rate'], $farmAverage['survival_rate'])) {
            $diff = $batchMetrics['survival_rate'] - $farmAverage['survival_rate'];
            $comparisons[] = sprintf(
                'Survival rate is %.1f%% %s farm average',
                abs($diff),
                $diff >= 0 ? 'above' : 'below'
            );
        }

        if (isset($batchMetrics['fcr'], $farmAverage['fcr'])) {
            $diff = $batchMetrics['fcr'] - $farmAverage['fcr'];
            $comparisons[] = sprintf(
                'FCR is %.2f %s farm average (%.2f vs %.2f)',
                abs($diff),
                $diff <= 0 ? 'better than' : 'worse than',
                $batchMetrics['fcr'],
                $farmAverage['fcr']
            );
        }

        return implode('. ', $comparisons);
    }

    /**
     * Get cost summary for multiple batches
     */
    public function getBatchesCostSummary(Collection $batches): array
    {
        $summary = [
            'total_batches' => $batches->count(),
            'total_birds' => $batches->sum('initial_quantity'),
            'total_cost' => 0,
            'total_revenue' => 0,
            'total_profit' => 0,
            'average_cost_per_bird' => 0,
            'by_type' => [],
        ];

        foreach ($batches as $batch) {
            $profitability = $this->calculateProfitability($batch);
            
            $summary['total_cost'] += $profitability['total_cost'];
            $summary['total_revenue'] += $profitability['total_revenue'];
            $summary['total_profit'] += $profitability['gross_profit'];

            // Group by batch type
            $type = $batch->batch_type;
            if (!isset($summary['by_type'][$type])) {
                $summary['by_type'][$type] = [
                    'count' => 0,
                    'total_cost' => 0,
                    'total_revenue' => 0,
                    'total_profit' => 0,
                ];
            }

            $summary['by_type'][$type]['count']++;
            $summary['by_type'][$type]['total_cost'] += $profitability['total_cost'];
            $summary['by_type'][$type]['total_revenue'] += $profitability['total_revenue'];
            $summary['by_type'][$type]['total_profit'] += $profitability['gross_profit'];
        }

        if ($summary['total_birds'] > 0) {
            $summary['average_cost_per_bird'] = $summary['total_cost'] / $summary['total_birds'];
        }

        return $summary;
    }
}
