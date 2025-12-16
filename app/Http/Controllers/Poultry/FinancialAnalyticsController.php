<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\PoultryInvoice;
use App\Models\PoultryPayment;
use App\Models\BatchCost;
use App\Models\PoultryBatch;
use App\Models\PoultryFarm;
use App\Models\Journal;
use App\Models\ChartOfAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FinancialAnalyticsController extends Controller
{
    /**
     * Financial analytics dashboard
     */
    public function index()
    {
        $farms = PoultryFarm::active()->get();
        
        // Overview stats for current month
        $currentMonth = now()->month;
        $currentYear = now()->year;
        
        $stats = [
            'monthly_revenue' => PoultryInvoice::whereMonth('invoice_date', $currentMonth)
                ->whereYear('invoice_date', $currentYear)
                ->sum('total_amount'),
            'monthly_costs' => BatchCost::whereMonth('cost_date', $currentMonth)
                ->whereYear('cost_date', $currentYear)
                ->sum('amount'),
            'accounts_receivable' => PoultryInvoice::where('payment_status', '!=', 'paid')
                ->sum(DB::raw('total_amount - paid_amount')),
            'cash_balance' => $this->getCashBalance(),
        ];
        
        $stats['monthly_profit'] = $stats['monthly_revenue'] - $stats['monthly_costs'];
        $stats['profit_margin'] = $stats['monthly_revenue'] > 0 
            ? ($stats['monthly_profit'] / $stats['monthly_revenue']) * 100 
            : 0;
        
        return view('poultry.analytics.financial.index', compact('farms', 'stats'));
    }

    /**
     * Cash flow analysis
     */
    public function cashFlow(Request $request)
    {
        $startDate = $request->input('start_date', now()->subMonths(6)->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));
        
        // Monthly cash inflows (payments received)
        $cashInflows = PoultryPayment::selectRaw('DATE_FORMAT(payment_date, "%Y-%m") as month, SUM(amount) as total')
            ->whereBetween('payment_date', [$startDate, $endDate])
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        
        // Monthly cash outflows (batch costs)
        $cashOutflows = BatchCost::selectRaw('DATE_FORMAT(cost_date, "%Y-%m") as month, SUM(amount) as total')
            ->whereBetween('cost_date', [$startDate, $endDate])
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        
        // Calculate net cash flow
        $netCashFlow = collect();
        $allMonths = $cashInflows->pluck('month')->merge($cashOutflows->pluck('month'))->unique()->sort();
        
        foreach ($allMonths as $month) {
            $inflow = $cashInflows->firstWhere('month', $month)->total ?? 0;
            $outflow = $cashOutflows->firstWhere('month', $month)->total ?? 0;
            
            $netCashFlow->push([
                'month' => $month,
                'inflow' => $inflow,
                'outflow' => $outflow,
                'net' => $inflow - $outflow,
            ]);
        }
        
        // Cash flow by category
        $inflowBySource = PoultryInvoice::select('order_type', DB::raw('SUM(total_amount) as total'))
            ->whereBetween('invoice_date', [$startDate, $endDate])
            ->where('payment_status', 'paid')
            ->groupBy('order_type')
            ->get();
        
        $outflowByCategory = BatchCost::select('cost_type', DB::raw('SUM(amount) as total'))
            ->whereBetween('cost_date', [$startDate, $endDate])
            ->groupBy('cost_type')
            ->get();
        
        return view('poultry.analytics.financial.cash-flow', compact(
            'cashInflows',
            'cashOutflows',
            'netCashFlow',
            'inflowBySource',
            'outflowByCategory',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Financial ratios and metrics
     */
    public function ratios(Request $request)
    {
        $period = $request->input('period', 'current_month');
        
        // Set date range based on period
        switch ($period) {
            case 'current_month':
                $startDate = now()->startOfMonth();
                $endDate = now()->endOfMonth();
                break;
            case 'last_month':
                $startDate = now()->subMonth()->startOfMonth();
                $endDate = now()->subMonth()->endOfMonth();
                break;
            case 'quarter':
                $startDate = now()->startOfQuarter();
                $endDate = now()->endOfQuarter();
                break;
            case 'year':
                $startDate = now()->startOfYear();
                $endDate = now()->endOfYear();
                break;
            default:
                $startDate = now()->startOfMonth();
                $endDate = now()->endOfMonth();
        }
        
        // Calculate financial metrics
        $revenue = PoultryInvoice::whereBetween('invoice_date', [$startDate, $endDate])
            ->sum('total_amount');
        
        $costs = BatchCost::whereBetween('cost_date', [$startDate, $endDate])
            ->sum('amount');
        
        $grossProfit = $revenue - $costs;
        $grossMargin = $revenue > 0 ? ($grossProfit / $revenue) * 100 : 0;
        
        // Current assets and liabilities
        $accountsReceivable = PoultryInvoice::where('payment_status', '!=', 'paid')
            ->sum(DB::raw('total_amount - paid_amount'));
        
        $cash = $this->getCashBalance();
        $currentAssets = $cash + $accountsReceivable;
        
        // Calculate more ratios
        $costBreakdown = BatchCost::whereBetween('cost_date', [$startDate, $endDate])
            ->select('cost_type', DB::raw('SUM(amount) as total'))
            ->groupBy('cost_type')
            ->get();
        
        $feedCost = $costBreakdown->firstWhere('cost_type', 'feed')->total ?? 0;
        $feedCostPercentage = $revenue > 0 ? ($feedCost / $revenue) * 100 : 0;
        
        // Return On Sales (ROS)
        $ros = $revenue > 0 ? ($grossProfit / $revenue) * 100 : 0;
        
        // Average Days to Pay
        $avgDaysToPay = $this->calculateAverageDaysToPay($startDate, $endDate);
        
        $ratios = [
            'gross_margin' => $grossMargin,
            'feed_cost_percentage' => $feedCostPercentage,
            'return_on_sales' => $ros,
            'avg_days_to_pay' => $avgDaysToPay,
            'revenue' => $revenue,
            'costs' => $costs,
            'gross_profit' => $grossProfit,
            'current_assets' => $currentAssets,
            'accounts_receivable' => $accountsReceivable,
            'cash' => $cash,
        ];
        
        return view('poultry.analytics.financial.ratios', compact(
            'ratios',
            'costBreakdown',
            'period',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Revenue trend analysis
     */
    public function revenueTrends(Request $request)
    {
        $months = $request->input('months', 12);
        $startDate = now()->subMonths($months);
        
        // Monthly revenue trends
        $monthlyRevenue = PoultryInvoice::selectRaw('DATE_FORMAT(invoice_date, "%Y-%m") as month, SUM(total_amount) as total')
            ->where('invoice_date', '>=', $startDate)
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        
        // Revenue by type
        $revenueByType = PoultryInvoice::select('order_type', DB::raw('SUM(total_amount) as total'))
            ->where('invoice_date', '>=', $startDate)
            ->groupBy('order_type')
            ->get();
        
        // Revenue by farm
        $revenueByFarm = PoultryInvoice::select('farm_id', DB::raw('SUM(total_amount) as total'))
            ->where('invoice_date', '>=', $startDate)
            ->with('farm')
            ->groupBy('farm_id')
            ->get();
        
        // Revenue by customer (top 10)
        $revenueByCustomer = PoultryInvoice::select('customer_id', DB::raw('SUM(total_amount) as total, COUNT(*) as invoice_count'))
            ->where('invoice_date', '>=', $startDate)
            ->with('customer')
            ->groupBy('customer_id')
            ->orderByDesc('total')
            ->limit(10)
            ->get();
        
        // Calculate growth rate
        $firstHalf = $monthlyRevenue->take(ceil($monthlyRevenue->count() / 2))->sum('total');
        $secondHalf = $monthlyRevenue->skip(ceil($monthlyRevenue->count() / 2))->sum('total');
        $growthRate = $firstHalf > 0 ? (($secondHalf - $firstHalf) / $firstHalf) * 100 : 0;
        
        return view('poultry.analytics.financial.revenue-trends', compact(
            'monthlyRevenue',
            'revenueByType',
            'revenueByFarm',
            'revenueByCustomer',
            'growthRate',
            'months'
        ));
    }

    /**
     * Profitability by farm and batch type
     */
    public function profitability(Request $request)
    {
        $period = $request->input('period', 'quarter');
        
        // Set date range
        switch ($period) {
            case 'month':
                $startDate = now()->startOfMonth();
                $endDate = now()->endOfMonth();
                break;
            case 'quarter':
                $startDate = now()->startOfQuarter();
                $endDate = now()->endOfQuarter();
                break;
            case 'year':
                $startDate = now()->startOfYear();
                $endDate = now()->endOfYear();
                break;
            default:
                $startDate = now()->startOfQuarter();
                $endDate = now()->endOfQuarter();
        }
        
        // Profitability by farm
        $farms = PoultryFarm::active()->get();
        $farmProfitability = collect();
        
        foreach ($farms as $farm) {
            $revenue = PoultryInvoice::where('farm_id', $farm->id)
                ->whereBetween('invoice_date', [$startDate, $endDate])
                ->sum('total_amount');
            
            $costs = BatchCost::whereHas('batch', function($q) use ($farm) {
                $q->where('farm_id', $farm->id);
            })
            ->whereBetween('cost_date', [$startDate, $endDate])
            ->sum('amount');
            
            $profit = $revenue - $costs;
            $margin = $revenue > 0 ? ($profit / $revenue) * 100 : 0;
            
            $farmProfitability->push([
                'farm' => $farm,
                'revenue' => $revenue,
                'costs' => $costs,
                'profit' => $profit,
                'margin' => $margin,
            ]);
        }
        
        // Profitability by batch type
        $batchTypes = ['broiler', 'layer'];
        $typeProfitability = collect();
        
        foreach ($batchTypes as $type) {
            $batches = PoultryBatch::where('batch_type', $type)
                ->whereBetween('placement_date', [$startDate, $endDate])
                ->pluck('id');
            
            $revenue = PoultryInvoice::whereHas('order', function($q) use ($batches) {
                $q->whereIn('batch_id', $batches);
            })
            ->whereBetween('invoice_date', [$startDate, $endDate])
            ->sum('total_amount');
            
            $costs = BatchCost::whereIn('batch_id', $batches)
                ->whereBetween('cost_date', [$startDate, $endDate])
                ->sum('amount');
            
            $profit = $revenue - $costs;
            $margin = $revenue > 0 ? ($profit / $revenue) * 100 : 0;
            
            $typeProfitability->push([
                'type' => $type,
                'revenue' => $revenue,
                'costs' => $costs,
                'profit' => $profit,
                'margin' => $margin,
            ]);
        }
        
        // Top and bottom performing batches
        $batchPerformance = PoultryBatch::with('farm')
            ->whereBetween('placement_date', [$startDate, $endDate])
            ->get()
            ->map(function($batch) use ($startDate, $endDate) {
                $revenue = PoultryInvoice::whereHas('order', function($q) use ($batch) {
                    $q->where('batch_id', $batch->id);
                })
                ->whereBetween('invoice_date', [$startDate, $endDate])
                ->sum('total_amount');
                
                $costs = BatchCost::where('batch_id', $batch->id)
                    ->whereBetween('cost_date', [$startDate, $endDate])
                    ->sum('amount');
                
                $profit = $revenue - $costs;
                
                return [
                    'batch' => $batch,
                    'revenue' => $revenue,
                    'costs' => $costs,
                    'profit' => $profit,
                ];
            })
            ->filter(function($item) {
                return $item['revenue'] > 0 || $item['costs'] > 0;
            })
            ->sortByDesc('profit');
        
        $topBatches = $batchPerformance->take(5);
        $bottomBatches = $batchPerformance->reverse()->take(5);
        
        return view('poultry.analytics.financial.profitability', compact(
            'farmProfitability',
            'typeProfitability',
            'topBatches',
            'bottomBatches',
            'period',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Get cash balance from accounts
     */
    protected function getCashBalance(): float
    {
        $cashAccount = ChartOfAccount::where('account_code', '1000')->first();
        $bankAccount = ChartOfAccount::where('account_code', '1050')->first();
        
        $cashBalance = $cashAccount ? $cashAccount->current_balance : 0;
        $bankBalance = $bankAccount ? $bankAccount->current_balance : 0;
        
        return $cashBalance + $bankBalance;
    }

    /**
     * Calculate average days to pay
     */
    protected function calculateAverageDaysToPay($startDate, $endDate): float
    {
        $payments = PoultryPayment::with('invoice')
            ->whereBetween('payment_date', [$startDate, $endDate])
            ->get();
        
        if ($payments->isEmpty()) {
            return 0;
        }
        
        $totalDays = $payments->sum(function($payment) {
            return Carbon::parse($payment->payment_date)
                ->diffInDays(Carbon::parse($payment->invoice->invoice_date));
        });
        
        return $totalDays / $payments->count();
    }
}
