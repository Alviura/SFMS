<?php

namespace App\Http\Controllers;

use App\Models\Cow;
use App\Models\MilkRecord;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MilkRecordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $cows = Cow::where('status', 'active')->orderBy('tag_id')->get();
        $users = User::all();

        // Today's production stats
        $today = Carbon::today();
        $todayProduction = MilkRecord::whereDate('record_date', $today)->sum('quantity');
        $todayMorningProduction = MilkRecord::whereDate('record_date', $today)->where('session', 'morning')->sum('quantity');
        $todayAfternoonProduction = MilkRecord::whereDate('record_date', $today)->where('session', 'afternoon')->sum('quantity');
        $todayEveningProduction = MilkRecord::whereDate('record_date', $today)->where('session', 'evening')->sum('quantity');

        $query = MilkRecord::query()
            ->select(
                'milk_records.record_date',
                'milk_records.cow_id',
                DB::raw('SUM(CASE WHEN milk_records.session = "morning" THEN milk_records.quantity ELSE 0 END) as morning_qty'),
                DB::raw('SUM(CASE WHEN milk_records.session = "afternoon" THEN milk_records.quantity ELSE 0 END) as afternoon_qty'),
                DB::raw('SUM(CASE WHEN milk_records.session = "evening" THEN milk_records.quantity ELSE 0 END) as evening_qty'),
                DB::raw('SUM(milk_records.quantity) as total_qty'),
                DB::raw('MAX(CAST(milk_records.is_contaminated AS UNSIGNED)) as is_contaminated_day'),
                'milk_production_targets.total_daily_target',
                'milk_production_targets.morning_target',
                'milk_production_targets.afternoon_target',
                'milk_production_targets.evening_target'
            )
            ->leftJoin('milk_production_targets', function ($join) {
                $join->on('milk_records.cow_id', '=', 'milk_production_targets.cow_id')
                     ->whereRaw('milk_records.record_date BETWEEN milk_production_targets.start_date AND milk_production_targets.end_date');
            })
            ->groupBy(
                'milk_records.record_date', 
                'milk_records.cow_id', 
                'milk_production_targets.total_daily_target',
                'milk_production_targets.morning_target',
                'milk_production_targets.afternoon_target',
                'milk_production_targets.evening_target'
            )
            ->with('cow');

        // Handle period shortcuts
        if ($request->filled('period')) {
            if ($request->period == 'today') {
                $request->merge([
                    'start_date' => Carbon::today()->toDateString(),
                    'end_date' => Carbon::today()->toDateString(),
                ]);
            } elseif ($request->period == 'weekly') {
                $request->merge([
                    'start_date' => Carbon::now()->startOfWeek()->toDateString(),
                    'end_date' => Carbon::now()->endOfWeek()->toDateString(),
                ]);
            }
        }

        // Filter by cow if provided
        if ($request->filled('cow_id')) {
            $query->where('milk_records.cow_id', $request->cow_id);
        }

        // Filter by date range if provided
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('record_date', [$request->start_date, $request->end_date]);
        }

        // Filter by total quantity range if provided
        if ($request->filled('min_quantity') || $request->filled('max_quantity')) {
            $query->havingRaw('SUM(quantity) BETWEEN ? AND ?', [
                $request->input('min_quantity', 0),
                $request->input('max_quantity', 1000) // A high number for max
            ]);
        }

        // Get sort parameters
        $sortField = $request->input('sort_by', 'record_date');
        $sortDirection = $request->input('sort_direction', 'desc');

        // Validate sort field
        $validSortFields = ['record_date', 'cow_id', 'total_qty'];
        if (!in_array($sortField, $validSortFields)) {
            $sortField = 'record_date';
        }
        
        if ($sortField === 'total_qty') {
            $query->orderBy('total_qty', $sortDirection);
        } else {
            $query->orderBy($sortField, $sortDirection);
        }

        // Get pagination parameters
        $perPage = $request->input('per_page', 15);

        // Execute query with pagination
        $milkRecords = $query->paginate($perPage)->appends($request->except('page'));

        return view('milk-records.index', compact(
            'milkRecords', 
            'cows', 
            'users', 
            'request',
            'todayProduction',
            'todayMorningProduction',
            'todayAfternoonProduction',
            'todayEveningProduction'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $cows = Cow::where('status', 'active')->orderBy('tag_id')->get();
        $selectedCow = null;
        
        if ($request->has('cow_id')) {
            $selectedCow = Cow::findOrFail($request->cow_id);
        }
        
        return view('milk-records.create', compact('cows', 'selectedCow'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cow_id' => 'required|exists:cows,id',
            'session' => 'required|in:morning,afternoon,evening',
            'quantity' => 'required|numeric|min:0',
            'fat_percentage' => 'nullable|numeric|min:0|max:100',
            'snf_percentage' => 'nullable|numeric|min:0|max:100',
            'protein_percentage' => 'nullable|numeric|min:0|max:100',
            'somatic_cell_count' => 'nullable|integer|min:0',
            'temperature' => 'nullable|numeric',
            'is_contaminated' => 'nullable|boolean',
            'milker_name' => 'nullable|string|max:255',
            'record_date' => 'required|date',
            'record_time' => 'required',
            'notes' => 'nullable|string|max:500',
        ]);
        
        $validated['user_id'] = Auth::id();
        
        $milkRecord = MilkRecord::create($validated);
        
        return redirect()->route('milk-records.records.show', $milkRecord)
            ->with('success', 'Milk record created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(MilkRecord $record)
    {
        $dailyRecords = MilkRecord::where('cow_id', $record->cow_id)
            ->where('record_date', $record->record_date)
            ->orderBy('session')
            ->get();

        $milkRecord = (object)[
            'id' => $record->id,
            'cow' => $record->cow,
            'user' => $record->user,
            'record_date' => $record->record_date,
            'notes' => $record->notes,
            'created_at' => $record->created_at,
            'updated_at' => $record->updated_at,
            'morning_amount' => $dailyRecords->where('session', 'morning')->first()->quantity ?? 0,
            'afternoon_amount' => $dailyRecords->where('session', 'afternoon')->first()->quantity ?? 0,
            'evening_amount' => $dailyRecords->where('session', 'evening')->first()->quantity ?? 0,
            'total_amount' => $dailyRecords->sum('quantity'),
            'records' => $dailyRecords,
            'fat_percentage' => $dailyRecords->avg('fat_percentage'),
            'snf_percentage' => $dailyRecords->avg('snf_percentage'),
            'protein_percentage' => $dailyRecords->avg('protein_percentage'),
            'somatic_cell_count' => $dailyRecords->avg('somatic_cell_count'),
            'is_contaminated' => $dailyRecords->first()->is_contaminated,
            'temperature' => $dailyRecords->avg('temperature'),
            'storage_status' => $dailyRecords->first()->storage_status,
            'record_time' => $dailyRecords->first()->record_time,
            'session' => $dailyRecords->first()->session,
            'milker_name' => $dailyRecords->first()->milker_name,
            'quantity' => $dailyRecords->first()->quantity,
            'production_target' => $record->cow->milkProductionTargets()
                ->where('start_date', '<=', $record->record_date)
                ->where('end_date', '>=', $record->record_date)
                ->first(),
        ];

        // --- Data for Production Trends Chart ---
        $cow = $record->cow;
        $endDate = Carbon::parse($record->record_date);
        $startDate = $endDate->copy()->subDays(29); // Last 30 days

        // Get historical production data, grouped by date
        $historicalProduction = MilkRecord::where('cow_id', $cow->id)
            ->whereBetween('record_date', [$startDate, $endDate])
            ->select('record_date', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('record_date')
            ->orderBy('record_date', 'asc')
            ->get()
            ->keyBy(function ($item) {
                return Carbon::parse($item->record_date)->toDateString();
            });

        // Get production targets for the period
        $productionTargets = $cow->milkProductionTargets()
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where('start_date', '<=', $endDate)
                    ->where('end_date', '>=', $startDate);
            })
            ->get();

        // Prepare the data for the chart
        $chartLabels = [];
        $productionValues = [];
        $targetValues = [];

        $currentDate = $startDate->copy();
        while ($currentDate <= $endDate) {
            $dateString = $currentDate->toDateString();
            $chartLabels[] = $currentDate->format('M d');

            // Find production for the current date
            $production = $historicalProduction->get($dateString);
            $productionValues[] = $production ? round($production->total_quantity, 2) : 0;

            // Find target for the current date
            $target = $productionTargets->first(function ($target) use ($currentDate) {
                return $currentDate->between(Carbon::parse($target->start_date), Carbon::parse($target->end_date));
            });
            $targetValues[] = $target ? $target->total_daily_target : null;
            
            $currentDate->addDay();
        }

        $productionTrendData = [
            'labels' => $chartLabels,
            'production' => $productionValues,
            'target' => $targetValues,
        ];

        return view('milk-records.show', compact('milkRecord', 'productionTrendData'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MilkRecord $record)
    {
        $milkRecord = $record;
        $cows = Cow::where('status', 'active')->orderBy('tag_id')->get();
        
        return view('milk-records.edit', compact('milkRecord', 'cows'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MilkRecord $record)
    {
        $milkRecord = $record;
        $validated = $request->validate([
            'cow_id' => 'required|exists:cows,id',
            'session' => 'required|in:morning,afternoon,evening',
            'quantity' => 'required|numeric|min:0',
            'fat_percentage' => 'nullable|numeric|min:0|max:100',
            'snf_percentage' => 'nullable|numeric|min:0|max:100',
            'protein_percentage' => 'nullable|numeric|min:0|max:100',
            'somatic_cell_count' => 'nullable|integer|min:0',
            'temperature' => 'nullable|numeric',
            'is_contaminated' => 'nullable|boolean',
            'milker_name' => 'nullable|string|max:255',
            'record_date' => 'required|date',
            'record_time' => 'required',
            'notes' => 'nullable|string|max:500',
        ]);
        
        $milkRecord->update($validated);
        
        return redirect()->route('milk-records.show', $milkRecord)
            ->with('success', 'Milk record updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MilkRecord $record)
    {
        $milkRecord = $record;
        $milkRecord->delete();
        
        return redirect()->route('milk-records.records.index')
            ->with('success', 'Milk record deleted successfully.');
    }

    /**
     * Display milk production analytics dashboard.
     */
    public function analytics(Request $request)
    {
        $cows = Cow::where('status', 'active')->orderBy('tag_id')->get();
        
        // Set default period if not provided
        $period = $request->input('period', 'daily');
        $customStartDate = $request->input('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $customEndDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));
        
        // Get selected cow if provided
        $selectedCowId = $request->input('cow_id');
        
        // Base query
        $query = MilkRecord::query();
        
        // Apply cow filter if selected
        if ($selectedCowId) {
            $query->where('cow_id', $selectedCowId);
        }
        
        // Apply date filters based on period
        switch ($period) {
            case 'daily':
                $startDate = Carbon::now()->subDays(7);
                $endDate = Carbon::now();
                $groupByFormat = 'Y-m-d';
                $labelFormat = 'M d';
                break;
            case 'weekly':
                $startDate = Carbon::now()->subWeeks(8);
                $endDate = Carbon::now();
                $groupByFormat = 'Y-W';
                $labelFormat = 'W';
                break;
            case 'monthly':
                $startDate = Carbon::now()->subMonths(12);
                $endDate = Carbon::now();
                $groupByFormat = 'Y-m';
                $labelFormat = 'M Y';
                break;
            case 'custom':
                $startDate = Carbon::parse($customStartDate);
                $endDate = Carbon::parse($customEndDate);
                
                // Determine appropriate grouping based on date range
                $diffInDays = $startDate->diffInDays($endDate);
                
                if ($diffInDays <= 31) {
                    $groupByFormat = 'Y-m-d';
                    $labelFormat = 'M d';
                } elseif ($diffInDays <= 120) {
                    $groupByFormat = 'Y-W';
                    $labelFormat = 'W';
                } else {
                    $groupByFormat = 'Y-m';
                    $labelFormat = 'M Y';
                }
                break;
            default:
                $startDate = Carbon::now()->subDays(7);
                $endDate = Carbon::now();
                $groupByFormat = 'Y-m-d';
                $labelFormat = 'M d';
        }
        
        // Apply date range filter
        $query->whereBetween('record_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')]);
        
        // Get total production by date
        $totalProductionByDate = $query->clone()
            ->select(
                DB::raw("DATE_FORMAT(record_date, '{$groupByFormat}') as date_group"),
                DB::raw('SUM(quantity) as total_quantity')
            )
            ->groupBy('date_group')
            ->orderBy('date_group')
            ->get();
        
        // Get production by session
        $productionBySession = $query->clone()
            ->select(
                DB::raw("DATE_FORMAT(record_date, '{$groupByFormat}') as date_group"),
                'session',
                DB::raw('SUM(quantity) as total_quantity')
            )
            ->groupBy('date_group', 'session')
            ->orderBy('date_group')
            ->get();
        
        // Get top producing cows
        $topCows = MilkRecord::whereBetween('record_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->select('cow_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('cow_id')
            ->orderByDesc('total_quantity')
            ->limit(10)
            ->with('cow')
            ->get();
        
        // Get production by cow (if no specific cow is selected)
        $productionByCow = [];
        if (!$selectedCowId) {
            $productionByCow = MilkRecord::whereBetween('record_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                ->select(
                    'cow_id',
                    DB::raw("DATE_FORMAT(record_date, '{$groupByFormat}') as date_group"),
                    DB::raw('SUM(quantity) as total_quantity')
                )
                ->groupBy('cow_id', 'date_group')
                ->orderBy('date_group')
                ->with('cow')
                ->get()
                ->groupBy('cow_id');
        }
        
        // Get detailed records for the table view
        $detailedRecordsQuery = MilkRecord::with('cow')
            ->whereBetween('record_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->when($selectedCowId, function ($query) use ($selectedCowId) {
                return $query->where('cow_id', $selectedCowId);
            });
            
        // Apply search filters for the detailed records table
        if ($request->filled('search_cow_id')) {
            $detailedRecordsQuery->where('cow_id', $request->search_cow_id);
        }
        
        if ($request->filled('search_start_date') && $request->filled('search_end_date')) {
            $detailedRecordsQuery->whereBetween('record_date', [
                $request->search_start_date, 
                $request->search_end_date
            ]);
        }
        
        if ($request->filled('search_min_quantity')) {
            $detailedRecordsQuery->where('quantity', '>=', $request->search_min_quantity);
        }
        
        if ($request->filled('search_max_quantity')) {
            $detailedRecordsQuery->where('quantity', '<=', $request->search_max_quantity);
        }
        
        // Apply sorting
        $sortBy = $request->input('search_sort_by', 'record_date');
        $sortDirection = $request->input('search_sort_direction', 'desc');
        
        // Validate sort field to prevent SQL injection
        $validSortFields = ['record_date', 'cow_id', 'quantity', 'session'];
        if (!in_array($sortBy, $validSortFields)) {
            $sortBy = 'record_date';
        }
        
        $detailedRecordsQuery->orderBy($sortBy, $sortDirection);
        
        // If not sorting by record_date as primary, add it as secondary sort
        if ($sortBy !== 'record_date') {
            $detailedRecordsQuery->orderBy('record_date', 'desc');
        }
        
        // Add session as final sort parameter if not already sorting by it
        if ($sortBy !== 'session') {
            $detailedRecordsQuery->orderBy('session');
        }
        
        // Get per page parameter
        $perPage = $request->input('search_per_page', 15);
        $validPerPageValues = [15, 25, 50, 100];
        if (!in_array($perPage, $validPerPageValues)) {
            $perPage = 15;
        }
        
        // Execute query with pagination
        $detailedRecords = $detailedRecordsQuery->paginate($perPage)
            ->appends($request->except('page'));
        
        // Prepare data for charts
        $chartLabels = $totalProductionByDate->pluck('date_group')->map(function ($dateGroup) use ($groupByFormat, $labelFormat) {
            if ($groupByFormat === 'Y-W') {
                // For weekly format, extract year and week
                $parts = explode('-', $dateGroup);
                if (count($parts) >= 2) {
                    $year = $parts[0];
                    $week = $parts[1];
                    return "Week {$week}, {$year}";
                }
                return $dateGroup; // Return as is if format doesn't match
            } else {
                try {
                    return Carbon::createFromFormat($groupByFormat, $dateGroup)->format($labelFormat);
                } catch (\Exception $e) {
                    // If date parsing fails, return the original string
                    return $dateGroup;
                }
            }
        });
        
        $chartData = $totalProductionByDate->pluck('total_quantity');
        
        // Prepare session data for charts
        $sessions = ['morning', 'afternoon', 'evening'];
        $sessionData = [];
        
        foreach ($sessions as $session) {
            $sessionData[$session] = [];
            
            foreach ($totalProductionByDate->pluck('date_group') as $dateGroup) {
                $record = $productionBySession->where('date_group', $dateGroup)
                    ->where('session', $session)
                    ->first();
                
                $sessionData[$session][] = $record ? $record->total_quantity : 0;
            }
        }
        
        // Prepare data for JavaScript
        $chartLabels = $chartLabels->toArray();
        $chartData = $chartData->toArray();
        $morningData = $sessionData['morning'];
        $afternoonData = $sessionData['afternoon'];
        $eveningData = $sessionData['evening'];
        
        // Calculate summary statistics
        $totalProduction = $totalProductionByDate->sum('total_quantity');
        $avgProduction = $totalProductionByDate->avg('total_quantity');
        $maxProduction = $totalProductionByDate->max('total_quantity');
        $minProduction = $totalProductionByDate->min('total_quantity');
        
        // Calculate session percentages
        $sessionTotals = $productionBySession->groupBy('session')
            ->map(function ($group) {
                return $group->sum('total_quantity');
            });
        
        $morningPercentage = $totalProduction > 0 ? ($sessionTotals->get('morning', 0) / $totalProduction) * 100 : 0;
        $afternoonPercentage = $totalProduction > 0 ? ($sessionTotals->get('afternoon', 0) / $totalProduction) * 100 : 0;
        $eveningPercentage = $totalProduction > 0 ? ($sessionTotals->get('evening', 0) / $totalProduction) * 100 : 0;
        
        // Get selected cow details if a cow is selected
        $selectedCow = null;
        $cowRecords = collect();
        $cowProductionChartData = ['labels' => [], 'data' => []];
        
        if ($selectedCowId) {
            $selectedCow = Cow::findOrFail($selectedCowId);
            
            // Get recent records for this cow
            $cowRecords = MilkRecord::where('cow_id', $selectedCowId)
                ->whereBetween('record_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                ->orderBy('record_date', 'desc')
                ->orderBy('session')
                ->take(10)
                ->get();
                
            // Prepare cow-specific chart data
            if (isset($productionByCow[$selectedCowId])) {
                $cowData = $productionByCow[$selectedCowId]->sortBy('date_group');
                $cowProductionChartData['labels'] = $cowData->pluck('date_group')->map(function ($dateGroup) use ($groupByFormat, $labelFormat) {
                    if ($groupByFormat === 'Y-W') {
                        $parts = explode('-', $dateGroup);
                        if (count($parts) >= 2) {
                            $year = $parts[0];
                            $week = $parts[1];
                            return "Week {$week}, {$year}";
                        }
                        return $dateGroup;
                    } else {
                        try {
                            return Carbon::createFromFormat($groupByFormat, $dateGroup)->format($labelFormat);
                        } catch (\Exception $e) {
                            return $dateGroup;
                        }
                    }
                })->toArray();
                
                $cowProductionChartData['data'] = $cowData->pluck('total_quantity')->toArray();
            }
        }
        
        // Add daily average to top cows
        $topCows->transform(function ($cow) use ($startDate, $endDate) {
            $dayCount = $startDate->diffInDays($endDate) + 1;
            $cow->daily_average = $cow->total_quantity / $dayCount;
            return $cow;
        });
        
        // Rename detailedRecords to recentRecords for the view
        $recentRecords = $detailedRecords;
        
        return view('milk-records.analytics', compact(
            'cows',
            'period',
            'customStartDate',
            'customEndDate',
            'selectedCowId',
            'selectedCow',
            'chartLabels',
            'chartData',
            'morningData',
            'afternoonData',
            'eveningData',
            'totalProduction',
            'avgProduction',
            'maxProduction',
            'minProduction',
            'morningPercentage',
            'afternoonPercentage',
            'eveningPercentage',
            'topCows',
            'productionByCow',
            'detailedRecords',
            'recentRecords',
            'cowRecords',
            'cowProductionChartData',
            'totalProductionByDate',
            'sessionTotals',
            'request'
        ));
    }

    /**
     * Export milk records data in various formats.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function export(Request $request)
    {
        // Get the requested format
        $format = $request->input('format', 'excel');
        
        // Get filter parameters from the request
        $cowId = $request->input('cow_id');
        $session = $request->input('session');
        $period = $request->input('period', 'daily');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        
        // Base query
        $query = MilkRecord::with(['cow', 'user']);
        
        // Apply filters
        if ($cowId) {
            $query->where('cow_id', $cowId);
        }
        
        if ($session) {
            $query->where('session', $session);
        }
        
        // Apply date range filter
        if ($startDate && $endDate) {
            $query->whereBetween('record_date', [$startDate, $endDate]);
        } else {
            // Default date range based on period
            switch ($period) {
                case 'daily':
                    $query->whereBetween('record_date', [Carbon::now()->subDays(7)->format('Y-m-d'), Carbon::now()->format('Y-m-d')]);
                    break;
                case 'weekly':
                    $query->whereBetween('record_date', [Carbon::now()->subWeeks(8)->format('Y-m-d'), Carbon::now()->format('Y-m-d')]);
                    break;
                case 'monthly':
                    $query->whereBetween('record_date', [Carbon::now()->subMonths(12)->format('Y-m-d'), Carbon::now()->format('Y-m-d')]);
                    break;
                default:
                    $query->whereBetween('record_date', [Carbon::now()->subDays(30)->format('Y-m-d'), Carbon::now()->format('Y-m-d')]);
            }
        }
        
        // Get the data
        $records = $query->orderBy('record_date', 'desc')->get();
        
        // Generate filename
        $filename = 'milk_records_' . date('Y-m-d_His');
        
        // Handle different export formats
        switch ($format) {
            case 'excel':
                return $this->exportExcel($records, $filename);
            case 'pdf':
                return $this->exportPdf($records, $filename);
            case 'csv':
                return $this->exportCsv($records, $filename);
            default:
                return redirect()->back()->with('error', 'Invalid export format specified.');
        }
    }
    
    /**
     * Export data to Excel format.
     *
     * @param  \Illuminate\Database\Eloquent\Collection  $records
     * @param  string  $filename
     * @return \Illuminate\Http\Response
     */
    private function exportExcel($records, $filename)
    {
        // Check if Laravel Excel is available
        if (class_exists('\Maatwebsite\Excel\Facades\Excel')) {
            // If you have Laravel Excel installed, you can use it here
            // This is a placeholder for the actual implementation
            return redirect()->back()->with('success', 'Excel export functionality will be implemented soon.');
        }
        
        // Fallback to CSV if Excel export is not available
        return $this->exportCsv($records, $filename);
    }
    
    /**
     * Export data to PDF format.
     *
     * @param  \Illuminate\Database\Eloquent\Collection  $records
     * @param  string  $filename
     * @return \Illuminate\Http\Response
     */
    private function exportPdf($records, $filename)
    {
        // Check if Laravel DomPDF is available
        if (class_exists('\Barryvdh\DomPDF\Facade')) {
            // If you have Laravel DomPDF installed, you can use it here
            // This is a placeholder for the actual implementation
            return redirect()->back()->with('success', 'PDF export functionality will be implemented soon.');
        }
        
        // Fallback message if PDF export is not available
        return redirect()->back()->with('error', 'PDF export is not available. Please contact the administrator.');
    }
    
    /**
     * Export data to CSV format.
     *
     * @param  \Illuminate\Database\Eloquent\Collection  $records
     * @param  string  $filename
     * @return \Illuminate\Http\Response
     */
    private function exportCsv($records, $filename)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '.csv"',
        ];
        
        $callback = function() use ($records) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($file, [
                'ID',
                'Cow Tag ID',
                'Cow Name',
                'Date',
                'Session',
                'Quantity (L)',
                'Fat %',
                'SNF %',
                'Protein %',
                'Somatic Cell Count',
                'Temperature',
                'Contaminated',
                'Milker Name',
                'Recorded By',
                'Notes'
            ]);
            
            // Add data rows
            foreach ($records as $record) {
                fputcsv($file, [
                    $record->id,
                    $record->cow->tag_id ?? 'N/A',
                    $record->cow->name ?? 'N/A',
                    $record->record_date->format('Y-m-d'),
                    ucfirst($record->session),
                    number_format($record->quantity, 1),
                    $record->fat_percentage ? number_format($record->fat_percentage, 1) : 'N/A',
                    $record->snf_percentage ? number_format($record->snf_percentage, 1) : 'N/A',
                    $record->protein_percentage ? number_format($record->protein_percentage, 1) : 'N/A',
                    $record->somatic_cell_count ?? 'N/A',
                    $record->temperature ?? 'N/A',
                    $record->is_contaminated ? 'Yes' : 'No',
                    $record->milker_name ?? 'N/A',
                    $record->user->name ?? 'N/A',
                    $record->notes ?? ''
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}
