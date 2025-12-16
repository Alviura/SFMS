<?php

namespace App\Http\Controllers;

use App\Models\Cow;
use App\Models\HealthRecord;
use App\Models\MilkRecord;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display the farm report.
     *
     * @return \Illuminate\Http\Response
     */
    public function farm()
    {
        // Get cow statistics
        $totalCows = Cow::count();
        $activeCows = Cow::where('status', 'active')->count();
        $milkingCows = Cow::where('status', 'active')
            ->where('reproductive_status', 'lactating')
            ->count();
        
        // Get active health issues
        $activeHealthIssues = HealthRecord::whereNotIn('status', ['completed', 'resolved'])->count();
        
        // Get recent milk production data (last 30 days)
        $recentMilkProduction = DB::table('milk_records')
            ->select(DB::raw('DATE(record_date) as date'), DB::raw('SUM(quantity) as total_quantity'))
            ->where('record_date', '>=', Carbon::now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->limit(30)
            ->get();
        
        return view('reports.farm', compact(
            'totalCows',
            'activeCows',
            'milkingCows',
            'activeHealthIssues',
            'recentMilkProduction'
        ));
    }

    /**
     * Display the milk production report.
     *
     * @return \Illuminate\Http\Response
     */
    public function milk()
    {
        // Get today's milk production
        $totalMilkToday = MilkRecord::whereDate('record_date', Carbon::today())
            ->sum('quantity');
        
        // Get this week's milk production
        $totalMilkThisWeek = MilkRecord::whereBetween('record_date', [
                Carbon::now()->startOfWeek(),
                Carbon::now()
            ])
            ->sum('quantity');
        
        // Get this month's milk production
        $totalMilkThisMonth = MilkRecord::whereBetween('record_date', [
                Carbon::now()->startOfMonth(),
                Carbon::now()
            ])
            ->sum('quantity');
        
        // Get daily milk production for the last 30 days
        $dailyProduction = DB::table('milk_records')
            ->select(DB::raw('DATE(record_date) as date'), DB::raw('SUM(quantity) as total_quantity'))
            ->where('record_date', '>=', Carbon::now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->get();
        
        // Get milk production by cow for the last 30 days
        $milkByCow = DB::table('milk_records')
            ->select('cow_id', DB::raw('SUM(quantity) as total_quantity'))
            ->where('record_date', '>=', Carbon::now()->subDays(30))
            ->groupBy('cow_id')
            ->orderBy('total_quantity', 'desc')
            ->limit(10)
            ->get();
        
        // Load cow data for each record
        foreach ($milkByCow as $record) {
            $record->cow = Cow::find($record->cow_id);
        }
        
        return view('reports.milk', compact(
            'totalMilkToday',
            'totalMilkThisWeek',
            'totalMilkThisMonth',
            'dailyProduction',
            'milkByCow'
        ));
    }

    /**
     * Display the health report.
     *
     * @return \Illuminate\Http\Response
     */
    public function health()
    {
        // Get active health issues
        $activeHealthIssues = HealthRecord::with('cow')
            ->whereNotIn('status', ['completed', 'resolved'])
            ->orderBy('record_date', 'desc')
            ->get();
        
        // Get recently resolved health issues (last 30 days)
        $recentlyResolvedIssues = HealthRecord::with('cow')
            ->whereIn('status', ['completed', 'resolved'])
            ->where('record_date', '>=', Carbon::now()->subDays(30))
            ->orderBy('record_date', 'desc')
            ->get();
        
        // Get health issues by type for the last 90 days
        $healthIssuesByType = DB::table('health_records')
            ->select('record_type', DB::raw('COUNT(*) as count'))
            ->where('record_date', '>=', Carbon::now()->subDays(90))
            ->groupBy('record_type')
            ->orderBy('count', 'desc')
            ->get();
        
        return view('reports.health', compact(
            'activeHealthIssues',
            'recentlyResolvedIssues',
            'healthIssuesByType'
        ));
    }

    /**
     * Display the financial report.
     *
     * @return \Illuminate\Http\Response
     */
    public function financial()
    {
        // For demonstration purposes, we'll use dummy data
        // In a real application, this would come from financial records
        
        // Current month revenue and expenses
        $totalRevenue = 250000;
        $totalExpenses = 180000;
        $profitMargin = ($totalRevenue > 0) ? (($totalRevenue - $totalExpenses) / $totalRevenue) * 100 : 0;
        
        // Year to date figures
        $revenueYTD = 1500000;
        $expensesYTD = 1100000;
        
        // Milk production revenue
        $totalMilkProduction = 15000; // liters
        $avgPricePerLiter = 10; // currency units
        $milkRevenue = $totalMilkProduction * $avgPricePerLiter;
        $milkRevenueYTD = 900000;
        
        // Revenue breakdown
        $cowSalesRevenue = 50000;
        $otherRevenue = $totalRevenue - $milkRevenue - $cowSalesRevenue;
        
        // Expense breakdown
        $feedExpenses = 80000;
        $vetExpenses = 30000;
        $laborExpenses = 40000;
        $maintenanceExpenses = 20000;
        $otherExpenses = $totalExpenses - $feedExpenses - $vetExpenses - $laborExpenses - $maintenanceExpenses;
        
        // Monthly financials for the last 12 months
        $monthlyFinancials = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i)->format('M Y');
            $monthlyFinancials[$month] = [
                'revenue' => rand(200000, 300000),
                'expenses' => rand(150000, 220000)
            ];
        }
        
        // Recent transactions
        $recentTransactions = collect();
        for ($i = 0; $i < 10; $i++) {
            $type = rand(0, 1) ? 'revenue' : 'expense';
            $recentTransactions->push((object)[
                'date' => Carbon::now()->subDays(rand(0, 30)),
                'description' => $type == 'revenue' 
                    ? ['Milk sales', 'Cow sales', 'Other income'][rand(0, 2)]
                    : ['Feed purchase', 'Veterinary services', 'Labor costs', 'Maintenance', 'Other expenses'][rand(0, 4)],
                'category' => $type == 'revenue' 
                    ? ['Sales', 'Asset Sales', 'Other'][rand(0, 2)]
                    : ['Feed', 'Veterinary', 'Labor', 'Maintenance', 'Other'][rand(0, 4)],
                'amount' => $type == 'revenue' ? rand(5000, 50000) : rand(1000, 30000),
                'type' => $type
            ]);
        }
        
        // Sort transactions by date (most recent first)
        $recentTransactions = $recentTransactions->sortByDesc('date');
        
        return view('reports.financial', compact(
            'totalRevenue',
            'totalExpenses',
            'profitMargin',
            'revenueYTD',
            'expensesYTD',
            'totalMilkProduction',
            'avgPricePerLiter',
            'milkRevenue',
            'milkRevenueYTD',
            'cowSalesRevenue',
            'otherRevenue',
            'feedExpenses',
            'vetExpenses',
            'laborExpenses',
            'maintenanceExpenses',
            'otherExpenses',
            'monthlyFinancials',
            'recentTransactions'
        ));
    }
}
