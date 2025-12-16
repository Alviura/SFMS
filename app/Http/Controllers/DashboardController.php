<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cow;
use App\Models\MilkRecord;
use App\Models\Employee;
use App\Models\Feed;
use App\Models\Vehicle;
use App\Models\Insemination;
use App\Models\Calving;
use App\Models\HealthRecord;
use App\Models\Vaccination;
use App\Models\EmployeeTask;
use App\Models\EmployeeAttendance;
use App\Models\EmployeePayroll;
use App\Models\MilkSupplier;
use App\Models\MilkCollection;
use App\Models\SupplierPayment;
use App\Models\ChartOfAccount;
use App\Models\Journal;
use App\Models\Budget;
use App\Models\Asset;
use App\Models\Field;
use App\Models\Crop;
use App\Models\FieldHarvest;
use App\Models\PoultryFarm;
use App\Models\PoultryBatch;
use App\Models\EggCollection;
use App\Models\PoultryHealthRecord;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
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
     * Switch between dairy and poultry dashboards
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function switchDashboard(Request $request)
    {
        $dashboard = $request->input('dashboard');
        
        // Validate the dashboard type
        if (!in_array($dashboard, ['dairy', 'poultry'])) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid dashboard type'
            ], 400);
        }
        
        // Store the active dashboard in session
        session(['active_dashboard' => $dashboard]);
        
        return response()->json([
            'success' => true,
            'dashboard' => $dashboard,
            'message' => 'Dashboard switched successfully'
        ]);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        try {
            $user = Auth::user();
            $role = $user->role;
            
            // Common data for all dashboards
            $data = [
                'user' => $user,
                'role' => $role
            ];
            
            // Role-specific dashboard data
            switch ($role) {
                case 'admin':
                    $this->adminDashboard($data);
                    break;
                case 'farm_manager':
                    $this->farmManagerDashboard($data);
                    break;
                case 'veterinarian':
                    $this->veterinarianDashboard($data);
                    break;
                case 'milker':
                    $this->milkerDashboard($data);
                    break;
                case 'accountant':
                    $this->accountantDashboard($data);
                    break;
                default:
                    $this->userDashboard($data);
                    break;
            }
            
            // Return the main dashboard view which will include the role-specific view
            return view('dashboard', $data);
        } catch (\Exception $e) {
            return response()->view('errors.500', ['exception' => $e], 500);
        }
    }
    
    /**
     * Redesigned Admin Dashboard - Comprehensive and Modern
     */
    public function adminDashboard()
    {
        // Basic livestock data
        $totalCows = Cow::where('status', 'active')->count();
        $milkToday = MilkRecord::whereDate('created_at', Carbon::today())->sum('quantity');
        
        // Employee data
        $totalEmployees = Employee::count();
        $employeesPresent = EmployeeAttendance::whereDate('attendance_date', Carbon::today())
            ->where('status', 'present')->count();
        
        // Financial data
        $totalRevenue = DB::table('journals')
            ->join('journal_entries', 'journals.id', '=', 'journal_entries.journal_id')
            ->join('chart_of_accounts', 'journal_entries.account_id', '=', 'chart_of_accounts.id')
            ->where('chart_of_accounts.type', 'revenue')
            ->where('journal_entries.type', 'credit')
            ->whereMonth('journals.date', Carbon::now()->month)
            ->whereYear('journals.date', Carbon::now()->year)
            ->sum('journal_entries.amount');
            
        $totalExpenses = DB::table('journals')
            ->join('journal_entries', 'journals.id', '=', 'journal_entries.journal_id')
            ->join('chart_of_accounts', 'journal_entries.account_id', '=', 'chart_of_accounts.id')
            ->where('chart_of_accounts.type', 'expense')
            ->where('journal_entries.type', 'debit')
            ->whereMonth('journals.date', Carbon::now()->month)
            ->whereYear('journals.date', Carbon::now()->year)
            ->sum('journal_entries.amount');
        
        // Get milk production data for the last 7 days for chart
        $milkLabels = [];
        $milkProduction = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $milkLabels[] = $date->format('M d');
            
            $milk = MilkRecord::whereDate('created_at', $date)->sum('quantity');
            $milkProduction[] = $milk;
        }
        
        // Get recent health issues
        $recentHealthIssues = HealthRecord::whereDate('created_at', '>=', Carbon::today()->subDays(7))
            ->with('cow')
            ->orderBy('created_at', 'desc')
            ->get();
            
        // Get low feed stock
        $lowFeedStock = Feed::lowInStock()->get();
        
        return view('dashboard.admin', compact(
            'totalCows',
            'milkToday',
            'totalRevenue',
            'totalExpenses',
            'employeesPresent',
            'totalEmployees',
            'milkLabels',
            'milkProduction',
            'recentHealthIssues',
            'lowFeedStock'
        ));
    }
    
    /**
     * Admin dashboard with comprehensive overview of all farm operations (INTEGRATED) - LEGACY
     */
    private function adminDashboardLegacy(&$data)
    {
        // DAIRY OPERATIONS DATA
        $data['totalCows'] = Cow::where('status', 'active')->count();
        $data['milkToday'] = MilkRecord::whereDate('created_at', Carbon::today())->sum('quantity');
        $data['dairyHealthIssues'] = HealthRecord::where('status', 'active')->count();
        
        // POULTRY OPERATIONS DATA
        $data['poultryFarms'] = PoultryFarm::count();
        $data['activeBatches'] = PoultryBatch::where('status', 'active')->count();
        $data['totalBirds'] = PoultryBatch::where('status', 'active')->sum('current_quantity');
        $data['eggsToday'] = EggCollection::whereDate('collection_date', Carbon::today())->sum('total_eggs_collected');
        $data['poultryHealthIssues'] = PoultryHealthRecord::where('resolution_status', 'ongoing')->count();
        
        // SHARED RESOURCES
        $data['totalEmployees'] = Employee::count();
        $data['employeesPresent'] = EmployeeAttendance::whereDate('attendance_date', Carbon::today())
            ->where('status', 'present')->count();
        $data['activeVehicles'] = Vehicle::where('is_active', true)->count();
        $data['totalVehicles'] = Vehicle::count();
        
        // FINANCIAL SUMMARY (INTEGRATED)
        $data['dairyRevenue'] = $this->getDairyRevenue();
        $data['poultryRevenue'] = $this->getPoultryRevenue();
        $data['totalRevenue'] = $data['dairyRevenue'] + $data['poultryRevenue'];
        $data['totalExpenses'] = $this->getTotalExpenses();
        $data['netProfit'] = $data['totalRevenue'] - $data['totalExpenses'];
        
        // Get milk production data for the last 7 days for chart
        $last7Days = [];
        $milkProduction = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $last7Days[] = $date->format('M d');
            
            $milk = MilkRecord::whereDate('created_at', $date)->sum('quantity');
            $milkProduction[] = $milk;
        }
        
        $data['last7Days'] = $last7Days;
        $data['milkProduction'] = $milkProduction;
        
        // Get top 5 milk producing cows
        $data['topCows'] = MilkRecord::select('cow_id', DB::raw('SUM(quantity) as total_milk'))
            ->whereDate('created_at', '>=', Carbon::today()->subDays(7))
            ->groupBy('cow_id')
            ->orderBy('total_milk', 'desc')
            ->take(5)
            ->with('cow')
            ->get();
        
        // Get upcoming events (vaccinations, inseminations, etc.)
        $data['upcomingVaccinations'] = Vaccination::where('next_vaccination_date', '>=', Carbon::today())
            ->where('next_vaccination_date', '<=', Carbon::today()->addDays(7))
            ->with('cow')
            ->get();
            
        $data['upcomingInseminations'] = Insemination::where('insemination_date', '>=', Carbon::today())
            ->where('insemination_date', '<=', Carbon::today()->addDays(7))
            ->with('cow')
            ->get();
            
        $data['expectedCalvings'] = Insemination::where('status', 'successful')
            ->whereNotNull('expected_calving_date')
            ->where('expected_calving_date', '>=', Carbon::today())
            ->where('expected_calving_date', '<=', Carbon::today()->addDays(14))
            ->with('cow')
            ->get();
            
        // Get feed inventory status
        $data['lowFeedStock'] = Feed::lowInStock()->get();
            
        // Get recent health issues (dairy)
        $data['recentHealthIssues'] = HealthRecord::whereDate('created_at', '>=', Carbon::today()->subDays(7))
            ->with('cow')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        // Pending tasks
        $data['pendingTasks'] = EmployeeTask::where('status', 'pending')->count();
        
        // CROSS-SYSTEM ALERTS
        $data['systemAlerts'] = array_merge(
            $this->getDairyAlerts(),
            $this->getPoultryAlerts()
        );
            
        // Set view to use modern design
        $data['view'] = 'dashboard.modern-integrated-admin';
    }
    
    /**
     * Farm Manager dashboard focused on farm operations and productivity
     */
    private function farmManagerDashboard(&$data)
    {
        // Get counts for info boxes
        $data['totalCows'] = Cow::where('status', 'active')->count();
        $data['totalEmployees'] = Employee::count();
        
        // Get milk production data for today
        $today = Carbon::today();
        $data['milkToday'] = MilkRecord::whereDate('created_at', $today)->sum('quantity');
        
        // Get milk production data for the last 7 days for chart
        $last7Days = [];
        $milkProduction = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $last7Days[] = $date->format('M d');
            
            $milk = MilkRecord::whereDate('created_at', $date)->sum('quantity');
            $milkProduction[] = $milk;
        }
        
        $data['last7Days'] = $last7Days;
        $data['milkProduction'] = $milkProduction;
        
        // Get top 5 milk producing cows
        $data['topCows'] = MilkRecord::select('cow_id', DB::raw('SUM(quantity) as total_milk'))
            ->whereDate('created_at', '>=', Carbon::today()->subDays(7))
            ->groupBy('cow_id')
            ->orderBy('total_milk', 'desc')
            ->take(5)
            ->with('cow')
            ->get();
        
        // Get upcoming events (vaccinations, inseminations, etc.)
        $data['upcomingVaccinations'] = Vaccination::where('next_vaccination_date', '>=', Carbon::today())
            ->where('next_vaccination_date', '<=', Carbon::today()->addDays(7))
            ->with('cow')
            ->get();
            
        $data['upcomingInseminations'] = Insemination::where('insemination_date', '>=', Carbon::today())
            ->where('insemination_date', '<=', Carbon::today()->addDays(7))
            ->with('cow')
            ->get();
            
        $data['expectedCalvings'] = Insemination::where('status', 'successful')
            ->whereNotNull('expected_calving_date')
            ->where('expected_calving_date', '>=', Carbon::today())
            ->where('expected_calving_date', '<=', Carbon::today()->addDays(14))
            ->with('cow')
            ->get();
            
        // Get feed inventory status
        $data['lowFeedStock'] = Feed::lowInStock()->get();
            
        // Get recent health issues
        $data['recentHealthIssues'] = HealthRecord::whereDate('created_at', '>=', Carbon::today()->subDays(7))
            ->with('cow')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
            
        // Employee attendance today
        $data['employeesPresent'] = EmployeeAttendance::whereDate('attendance_date', Carbon::today())
            ->where('status', 'present')
            ->count();
            
        // Pending tasks
        $data['pendingTasks'] = EmployeeTask::where('status', 'pending')
            ->count();
            
        // Field and crop data
        $data['activeFields'] = Field::where('status', 'active')->count();
        $data['activeCrops'] = Crop::where('status', 'active')->count();
        $data['recentHarvests'] = FieldHarvest::whereDate('harvest_date', '>=', Carbon::today()->subDays(30))
            ->with('field', 'crop')
            ->orderBy('harvest_date', 'desc')
            ->take(5)
            ->get();
            
        $data['view'] = 'dashboard.farm_manager';
    }
    
    /**
     * Veterinarian dashboard focused on animal health and reproduction
     */
    private function veterinarianDashboard(&$data)
    {
        // Get counts for info boxes
        $data['totalCows'] = Cow::where('status', 'active')->count();
        $data['activeHealthIssues'] = HealthRecord::active()->count();
        $data['newHealthIssues'] = HealthRecord::whereDate('created_at', Carbon::today())->count();
        
        // Get all active cows for the form
        $data['cows'] = Cow::where('status', 'active')->get();
            
        // Get upcoming events (vaccinations, inseminations, etc.)
        $data['upcomingVaccinations'] = Vaccination::where('next_vaccination_date', '>=', Carbon::today())
            ->where('next_vaccination_date', '<=', Carbon::today()->addDays(14))
            ->with('cow')
            ->get();
            
        $data['upcomingInseminations'] = Insemination::where('insemination_date', '>=', Carbon::today())
            ->where('insemination_date', '<=', Carbon::today()->addDays(14))
            ->with('cow')
            ->get();
            
        $data['expectedCalvings'] = Insemination::where('status', 'successful')
            ->whereNotNull('expected_calving_date')
            ->where('expected_calving_date', '>=', Carbon::today())
            ->where('expected_calving_date', '<=', Carbon::today()->addDays(30))
            ->with('cow')
            ->get();
            
        // Get recent health issues
        $data['recentHealthIssues'] = HealthRecord::whereDate('created_at', '>=', Carbon::today()->subDays(14))
            ->with('cow')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();
            
        // Get medications inventory (mock data - in a real app, this would come from a medications table)
        $data['medications'] = collect([
            (object)[
                'id' => 1,
                'name' => 'Antibiotics',
                'current_stock' => 25.5,
                'unit' => 'bottles',
                'reorder_level' => 10
            ],
            (object)[
                'id' => 2,
                'name' => 'Vaccines',
                'current_stock' => 50,
                'unit' => 'doses',
                'reorder_level' => 20
            ],
            (object)[
                'id' => 3,
                'name' => 'Dewormers',
                'current_stock' => 8,
                'unit' => 'bottles',
                'reorder_level' => 10
            ],
            (object)[
                'id' => 4,
                'name' => 'Vitamins',
                'current_stock' => 15,
                'unit' => 'packs',
                'reorder_level' => 5
            ],
            (object)[
                'id' => 5,
                'name' => 'Pain Relievers',
                'current_stock' => 12,
                'unit' => 'bottles',
                'reorder_level' => 5
            ]
        ]);
        
        // Health statistics data for charts
        $last6Months = [];
        $monthlyHealthIssues = [];
        $monthlyVaccinations = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $last6Months[] = $date->format('M Y');
            
            $healthIssues = HealthRecord::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
                
            $vaccinations = Vaccination::whereMonth('vaccination_date', $date->month)
                ->whereYear('vaccination_date', $date->year)
                ->count();
                
            $monthlyHealthIssues[] = $healthIssues;
            $monthlyVaccinations[] = $vaccinations;
        }
        
        $data['last6Months'] = $last6Months;
        $data['monthlyHealthIssues'] = $monthlyHealthIssues;
        $data['monthlyVaccinations'] = $monthlyVaccinations;
        
        // Breeding statistics for chart
        $data['breedingStats'] = [
            'Open' => Cow::where('status', 'active')
                ->where('reproductive_status', 'open')
                ->count(),
            'Pregnant' => Cow::where('status', 'active')
                ->where('reproductive_status', 'pregnant')
                ->count(),
            'Inseminated' => Cow::where('status', 'active')
                ->where('reproductive_status', 'inseminated')
                ->count(),
            'Lactating' => Cow::where('status', 'active')
                ->where('reproductive_status', 'lactating')
                ->count(),
            'Dry' => Cow::where('status', 'active')
                ->where('reproductive_status', 'dry')
                ->count()
        ];
        
        // Common health issues for chart
        $data['commonHealthIssues'] = [
            'Mastitis' => HealthRecord::where('diagnosis', 'like', '%mastitis%')->count(),
            'Lameness' => HealthRecord::where('diagnosis', 'like', '%lame%')->count(),
            'Respiratory' => HealthRecord::where('diagnosis', 'like', '%respiratory%')->count(),
            'Digestive' => HealthRecord::where('diagnosis', 'like', '%digestive%')->count(),
            'Reproductive' => HealthRecord::where('diagnosis', 'like', '%reproductive%')->count(),
            'Others' => HealthRecord::whereNotIn('diagnosis', ['mastitis', 'lameness', 'respiratory', 'digestive', 'reproductive'])->count()
        ];
            
        $data['view'] = 'dashboard.veterinarian';
    }
    
    /**
     * Milker dashboard focused on milk production and cow management
     */
    private function milkerDashboard(&$data)
    {
        // Get counts for info boxes
        $data['totalCows'] = Cow::where('status', 'active')->count();
        $data['lactatingCows'] = Cow::where('status', 'active')
            ->where('reproductive_status', 'lactating')
            ->count();
            
        // Get milk production data for today
        $today = Carbon::today();
        $data['milkToday'] = MilkRecord::whereDate('created_at', $today)->sum('quantity');
        $data['milkYesterday'] = MilkRecord::whereDate('created_at', Carbon::yesterday())->sum('quantity');
        
        // Calculate percentage change
        if ($data['milkYesterday'] > 0) {
            $data['milkPercentChange'] = (($data['milkToday'] - $data['milkYesterday']) / $data['milkYesterday']) * 100;
        } else {
            $data['milkPercentChange'] = 0;
        }
        
        // Get milk production data for the last 7 days for chart
        $last7Days = [];
        $milkProduction = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $last7Days[] = $date->format('M d');
            
            $milk = MilkRecord::whereDate('created_at', $date)->sum('quantity');
            $milkProduction[] = $milk;
        }
        
        $data['last7Days'] = $last7Days;
        $data['milkProduction'] = $milkProduction;
        
        // Get top 5 milk producing cows
        $data['topCows'] = MilkRecord::select('cow_id', DB::raw('SUM(quantity) as total_milk'))
            ->whereDate('created_at', '>=', Carbon::today()->subDays(7))
            ->groupBy('cow_id')
            ->orderBy('total_milk', 'desc')
            ->take(5)
            ->with('cow')
            ->get();
            
        // Get cows that need to be milked (not milked today)
        $data['cowsToMilk'] = Cow::where('status', 'active')
            ->where('reproductive_status', 'lactating')
            ->whereDoesntHave('milkRecords', function($query) {
                $query->whereDate('created_at', Carbon::today());
            })
            ->get();
            
        // Get recent milk records
        $data['recentMilkRecords'] = MilkRecord::with('cow')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();
            
        $data['view'] = 'dashboard.milker';
    }
    
    /**
     * Accountant dashboard focused on financial data
     */
    private function accountantDashboard(&$data)
    {
        // Financial summary for current month
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;
        
        $data['totalRevenue'] = DB::table('journals')
            ->join('journal_entries', 'journals.id', '=', 'journal_entries.journal_id')
            ->join('chart_of_accounts', 'journal_entries.account_id', '=', 'chart_of_accounts.id')
            ->where('chart_of_accounts.type', 'revenue')
            ->where('journal_entries.type', 'credit')
            ->whereMonth('journals.date', $currentMonth)
            ->whereYear('journals.date', $currentYear)
            ->sum('journal_entries.amount');
            
        $data['totalExpenses'] = DB::table('journals')
            ->join('journal_entries', 'journals.id', '=', 'journal_entries.journal_id')
            ->join('chart_of_accounts', 'journal_entries.account_id', '=', 'chart_of_accounts.id')
            ->where('chart_of_accounts.type', 'expense')
            ->where('journal_entries.type', 'debit')
            ->whereMonth('journals.date', $currentMonth)
            ->whereYear('journals.date', $currentYear)
            ->sum('journal_entries.amount');
            
        // Count pending invoices
        $data['pendingInvoices'] = DB::table('journals')
            ->where('type', 'invoice')
            ->where('status', 'pending')
            ->count();
            
        // Get pending invoices list
        $data['pendingInvoicesList'] = DB::table('journals')
            ->where('type', 'invoice')
            ->where('status', 'pending')
            ->select('id', 'reference_number as invoice_number', 'description as client_name', 'total_credit as amount', 'date as due_date', 'status')
            ->orderBy('date', 'asc')
            ->take(10)
            ->get();
            
        // Get recent transactions
        $data['recentTransactions'] = DB::table('journals')
            ->select('id', 'date as transaction_date', 'description', 'type', 'total_credit as amount')
            ->orderBy('date', 'desc')
            ->take(10)
            ->get();
            
        // Get revenue and expense data for the last 6 months for chart
        $last6Months = [];
        $monthlyRevenue = [];
        $monthlyExpenses = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $last6Months[] = $date->format('M Y');
            
            $revenue = DB::table('journals')
                ->join('journal_entries', 'journals.id', '=', 'journal_entries.journal_id')
                ->join('chart_of_accounts', 'journal_entries.account_id', '=', 'chart_of_accounts.id')
                ->where('chart_of_accounts.type', 'revenue')
                ->where('journal_entries.type', 'credit')
                ->whereMonth('journals.date', $date->month)
                ->whereYear('journals.date', $date->year)
                ->sum('journal_entries.amount');
                
            $expense = DB::table('journals')
                ->join('journal_entries', 'journals.id', '=', 'journal_entries.journal_id')
                ->join('chart_of_accounts', 'journal_entries.account_id', '=', 'chart_of_accounts.id')
                ->where('chart_of_accounts.type', 'expense')
                ->where('journal_entries.type', 'debit')
                ->whereMonth('journals.date', $date->month)
                ->whereYear('journals.date', $date->year)
                ->sum('journal_entries.amount');
                
            $monthlyRevenue[] = $revenue;
            $monthlyExpenses[] = $expense;
        }
        
        $data['last6Months'] = $last6Months;
        $data['monthlyRevenue'] = $monthlyRevenue;
        $data['monthlyExpenses'] = $monthlyExpenses;
        
        // Get expense categories for chart
        $data['expenseCategories'] = DB::table('journals')
            ->join('journal_entries', 'journals.id', '=', 'journal_entries.journal_id')
            ->join('chart_of_accounts', 'journal_entries.account_id', '=', 'chart_of_accounts.id')
            ->where('chart_of_accounts.type', 'expense')
            ->where('journal_entries.type', 'debit')
            ->whereMonth('journals.date', $currentMonth)
            ->whereYear('journals.date', $currentYear)
            ->select('chart_of_accounts.name', DB::raw('SUM(journal_entries.amount) as total'))
            ->groupBy('chart_of_accounts.name')
            ->orderBy('total', 'desc')
            ->pluck('total', 'name')
            ->toArray();
            
        // Get upcoming payments
        $data['upcomingPayments'] = DB::table('journals')
            ->where('type', 'expense')
            ->where('status', 'pending')
            ->select('description', 'total_debit as amount', 'date as due_date')
            ->orderBy('date', 'asc')
            ->take(5)
            ->get();
            
        // Cash flow data
        $data['openingBalance'] = 50000; // Mock data
        $data['totalInflow'] = $data['totalRevenue'];
        $data['totalOutflow'] = $data['totalExpenses'];
        
        // Milk sales data for chart
        $last7Days = [];
        $milkQuantities = [];
        $milkRevenue = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $last7Days[] = $date->format('M d');
            
            $quantity = MilkRecord::whereDate('created_at', $date)->sum('quantity');
            $revenue = $quantity * 50; // Assuming 50 per liter
            
            $milkQuantities[] = $quantity;
            $milkRevenue[] = $revenue;
        }
        
        $data['last7Days'] = $last7Days;
        $data['milkQuantities'] = $milkQuantities;
        $data['milkRevenue'] = $milkRevenue;
        
        // Payroll summary
        $data['totalEmployees'] = Employee::count();
        
        // Mock payroll data by department
        $data['payrollSummary'] = [
            'Farm Workers' => ['count' => 15, 'total' => 150000],
            'Milkers' => ['count' => 8, 'total' => 80000],
            'Veterinarians' => ['count' => 2, 'total' => 40000],
            'Managers' => ['count' => 3, 'total' => 90000],
            'Others' => ['count' => 5, 'total' => 50000]
        ];
        
        $data['totalPayroll'] = array_sum(array_column($data['payrollSummary'], 'total'));
            
        $data['view'] = 'dashboard.accountant';
    }
    
    /**
     * Default user dashboard with basic information
     */
    private function userDashboard(&$data)
    {
        // Get counts for info boxes
        $data['totalCows'] = Cow::where('status', 'active')->count();
        $data['totalEmployees'] = Employee::count();
        $data['activeFields'] = Field::where('status', 'active')->count();
        $data['totalVehicles'] = Vehicle::count();
        $data['activeVehicles'] = Vehicle::where('is_active', true)->count();
        
        // Get cow status counts
        $data['lactatingCows'] = Cow::where('status', 'active')
            ->where('reproductive_status', 'lactating')
            ->count();
        $data['pregnantCows'] = Cow::where('status', 'active')
            ->where('reproductive_status', 'pregnant')
            ->count();
        
        // Get milk production data for today
        $today = Carbon::today();
        $data['milkToday'] = MilkRecord::whereDate('created_at', $today)->sum('quantity');
        
        // Get milk production data for the last 7 days for chart
        $last7Days = [];
        $milkProduction = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $last7Days[] = $date->format('M d');
            
            $milk = MilkRecord::whereDate('created_at', $date)->sum('quantity');
            $milkProduction[] = $milk;
        }
        
        $data['last7Days'] = $last7Days;
        $data['milkProduction'] = $milkProduction;
        
        // Get top 5 milk producing cows
        $data['topCows'] = MilkRecord::select('cow_id', DB::raw('SUM(quantity) as total_milk'))
            ->whereDate('created_at', '>=', Carbon::today()->subDays(7))
            ->groupBy('cow_id')
            ->orderBy('total_milk', 'desc')
            ->take(5)
            ->with('cow')
            ->get();
        
        // Get recent health issues
        $data['recentHealthIssues'] = HealthRecord::whereDate('created_at', '>=', Carbon::today()->subDays(7))
            ->with('cow')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        // Get upcoming events (vaccinations, inseminations, etc.)
        $data['upcomingVaccinations'] = Vaccination::where('next_vaccination_date', '>=', Carbon::today())
            ->where('next_vaccination_date', '<=', Carbon::today()->addDays(7))
            ->with('cow')
            ->get();
            
        $data['upcomingInseminations'] = Insemination::where('insemination_date', '>=', Carbon::today())
            ->where('insemination_date', '<=', Carbon::today()->addDays(7))
            ->with('cow')
            ->get();
            
        $data['expectedCalvings'] = Insemination::where('status', 'successful')
            ->whereNotNull('expected_calving_date')
            ->where('expected_calving_date', '>=', Carbon::today())
            ->where('expected_calving_date', '<=', Carbon::today()->addDays(14))
            ->with('cow')
            ->get();
        
        // Get recent harvests
        $data['recentHarvests'] = FieldHarvest::whereDate('harvest_date', '>=', Carbon::today()->subDays(30))
            ->with('field', 'crop')
            ->orderBy('harvest_date', 'desc')
            ->take(5)
            ->get();
        
        // Pending tasks
        $data['pendingTasks'] = EmployeeTask::where('status', 'pending')
            ->count();
            
        // Mock weather data (in a real app, this would come from a weather API)
        $data['weatherData'] = [
            'temperature' => rand(18, 32) . '°C',
            'condition' => 'Partly Cloudy',
            'humidity' => rand(40, 90) . '%',
            'wind' => rand(3, 15) . ' km/h',
            'rainfall' => '0 mm'
        ];
        
        // Mock farm news (in a real app, this would come from a news/announcements table)
        $data['farmNews'] = collect([
            (object)[
                'id' => 1,
                'title' => 'New Milking Equipment Installed',
                'content' => 'We have installed new milking equipment that will improve efficiency and milk quality.',
                'created_at' => Carbon::now()->subDays(2),
                'user' => (object)['name' => 'Farm Manager']
            ],
            (object)[
                'id' => 2,
                'title' => 'Upcoming Farm Inspection',
                'content' => 'The annual farm inspection by the agricultural department is scheduled for next week.',
                'created_at' => Carbon::now()->subDays(5),
                'user' => (object)['name' => 'Admin']
            ],
            (object)[
                'id' => 3,
                'title' => 'New Feed Supplier',
                'content' => 'We have partnered with a new feed supplier to ensure better quality feed for our livestock.',
                'created_at' => Carbon::now()->subDays(7),
                'user' => (object)['name' => 'Farm Manager']
            ]
        ]);
            
        $data['view'] = 'dashboard.user';
    }
    
    /**
     * Helper Methods for Integrated Dashboard
     */
    
    /**
     * Get dairy revenue for current month
     */
    private function getDairyRevenue()
    {
        // Check if journal_entries table has source_system column
        $hasSourceSystem = DB::getSchemaBuilder()->hasColumn('journal_entries', 'source_system');
        
        if ($hasSourceSystem) {
            return DB::table('journal_entries')
                ->join('chart_of_accounts', 'journal_entries.account_id', '=', 'chart_of_accounts.id')
                ->where('journal_entries.source_system', 'dairy')
                ->whereIn('chart_of_accounts.account_code', ['4110', '4120']) // Milk & Livestock sales
                ->whereMonth('journal_entries.created_at', Carbon::now()->month)
                ->whereYear('journal_entries.created_at', Carbon::now()->year)
                ->sum('journal_entries.credit');
        }
        
        // Fallback: Get all dairy-related revenue
        return DB::table('journals')
            ->join('journal_entries', 'journals.id', '=', 'journal_entries.journal_id')
            ->join('chart_of_accounts', 'journal_entries.account_id', '=', 'chart_of_accounts.id')
            ->whereIn('chart_of_accounts.account_code', ['4110', '4120']) // Milk & Livestock sales
            ->where('journal_entries.type', 'credit')
            ->whereMonth('journals.date', Carbon::now()->month)
            ->whereYear('journals.date', Carbon::now()->year)
            ->sum('journal_entries.amount');
    }
    
    /**
     * Get poultry revenue for current month
     */
    private function getPoultryRevenue()
    {
        // Check if journal_entries table has source_system column
        $hasSourceSystem = DB::getSchemaBuilder()->hasColumn('journal_entries', 'source_system');
        
        if ($hasSourceSystem) {
            return DB::table('journal_entries')
                ->join('chart_of_accounts', 'journal_entries.account_id', '=', 'chart_of_accounts.id')
                ->where('journal_entries.source_system', 'poultry')
                ->whereIn('chart_of_accounts.account_code', ['4210', '4220']) // Egg & Bird sales
                ->whereMonth('journal_entries.created_at', Carbon::now()->month)
                ->whereYear('journal_entries.created_at', Carbon::now()->year)
                ->sum('journal_entries.credit');
        }
        
        // Fallback: Get all poultry-related revenue
        return DB::table('journals')
            ->join('journal_entries', 'journals.id', '=', 'journal_entries.journal_id')
            ->join('chart_of_accounts', 'journal_entries.account_id', '=', 'chart_of_accounts.id')
            ->whereIn('chart_of_accounts.account_code', ['4210', '4220']) // Egg & Bird sales
            ->where('journal_entries.type', 'credit')
            ->whereMonth('journals.date', Carbon::now()->month)
            ->whereYear('journals.date', Carbon::now()->year)
            ->sum('journal_entries.amount');
    }
    
    /**
     * Get total expenses for current month
     */
    private function getTotalExpenses()
    {
        return DB::table('journals')
            ->join('journal_entries', 'journals.id', '=', 'journal_entries.journal_id')
            ->join('chart_of_accounts', 'journal_entries.account_id', '=', 'chart_of_accounts.id')
            ->where('chart_of_accounts.type', 'expense')
            ->where('journal_entries.type', 'debit')
            ->whereMonth('journals.date', Carbon::now()->month)
            ->whereYear('journals.date', Carbon::now()->year)
            ->sum('journal_entries.amount');
    }
    
    /**
     * Get dairy system alerts
     */
    private function getDairyAlerts()
    {
        $alerts = [];
        
        // Low feed stock
        $lowFeed = Feed::whereRaw('current_quantity < minimum_quantity')->count();
        if ($lowFeed > 0) {
            $alerts[] = [
                'type' => 'warning',
                'system' => 'dairy',
                'message' => "{$lowFeed} feed items below minimum stock level",
                'icon' => 'fa-exclamation-triangle',
                'link' => url('/feeds')
            ];
        }
        
        // Active health issues
        $healthIssues = HealthRecord::where('status', 'active')->count();
        if ($healthIssues > 0) {
            $alerts[] = [
                'type' => 'danger',
                'system' => 'dairy',
                'message' => "{$healthIssues} active health issues",
                'icon' => 'fa-heartbeat',
                'link' => url('/health-records')
            ];
        }
        
        // Upcoming vaccinations
        $upcomingVaccinations = Vaccination::where('next_vaccination_date', '>=', Carbon::today())
            ->where('next_vaccination_date', '<=', Carbon::today()->addDays(3))
            ->count();
        if ($upcomingVaccinations > 0) {
            $alerts[] = [
                'type' => 'info',
                'system' => 'dairy',
                'message' => "{$upcomingVaccinations} vaccinations due in next 3 days",
                'icon' => 'fa-syringe',
                'link' => url('/vaccinations')
            ];
        }
        
        return $alerts;
    }
    
    /**
     * Get poultry system alerts
     */
    private function getPoultryAlerts()
    {
        $alerts = [];
        
        try {
            // Low poultry feed stock
            $lowFeed = \App\Models\PoultryFeed::where('current_stock', '<', DB::raw('reorder_level'))->count();
            if ($lowFeed > 0) {
                $alerts[] = [
                    'type' => 'warning',
                    'system' => 'poultry',
                    'message' => "{$lowFeed} poultry feed items below reorder level",
                    'icon' => 'fa-exclamation-triangle',
                    'link' => route('poultry.feeds.index')
                ];
            }
        } catch (\Exception $e) {
            // Feed model may not exist yet
        }
        
        // Active poultry health issues
        $healthIssues = PoultryHealthRecord::where('resolution_status', 'ongoing')->count();
        if ($healthIssues > 0) {
            $alerts[] = [
                'type' => 'danger',
                'system' => 'poultry',
                'message' => "{$healthIssues} active poultry health issues",
                'icon' => 'fa-notes-medical',
                'link' => route('poultry.health-records.index')
            ];
        }
        
        // High mortality batches (mortality_rate > 5%)
        $highMortality = PoultryBatch::where('mortality_rate', '>', 5)
            ->where('status', 'active')
            ->count();
        if ($highMortality > 0) {
            $alerts[] = [
                'type' => 'danger',
                'system' => 'poultry',
                'message' => "{$highMortality} batches with high mortality rate (>5%)",
                'icon' => 'fa-skull',
                'link' => route('poultry.batches.index')
            ];
        }
        
        // Low egg production warning
        $todayEggs = EggCollection::whereDate('collection_date', Carbon::today())->sum('total_eggs_collected');
        $yesterdayEggs = EggCollection::whereDate('collection_date', Carbon::yesterday())->sum('total_eggs_collected');
        
        if ($yesterdayEggs > 0 && $todayEggs < ($yesterdayEggs * 0.7)) {
            $drop = round((($yesterdayEggs - $todayEggs) / $yesterdayEggs) * 100);
            $alerts[] = [
                'type' => 'warning',
                'system' => 'poultry',
                'message' => "Egg production dropped by {$drop}% today",
                'icon' => 'fa-egg',
                'link' => route('poultry.egg-collections.index')
            ];
        }
        
        return $alerts;
    }
}
