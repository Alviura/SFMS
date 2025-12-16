<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\PoultryFarm;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FarmController extends Controller
{
    /**
     * Display a listing of poultry farms.
     */
    public function index(Request $request)
    {
        $query = PoultryFarm::with(['manager', 'houses']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by farm type
        if ($request->has('farm_type')) {
            $query->where('farm_type', $request->farm_type);
        }

        // Search by name or code
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $farms = $query->latest()->paginate(15);

        return view('poultry.farms.index', compact('farms'));
    }

    /**
     * Show the form for creating a new farm.
     */
    public function create()
    {
        $managers = Employee::active()->get();
        
        // Get statistics for the create page
        $totalFarms = PoultryFarm::count();
        $totalHouses = DB::table('poultry_houses')->count();
        $totalCapacity = PoultryFarm::sum('total_capacity');
        
        // Calculate average utilization
        $farms = PoultryFarm::all();
        $avgUtilization = 0;
        
        if ($farms->count() > 0) {
            $totalUtilization = 0;
            foreach ($farms as $farm) {
                // Calculate utilization rate for each farm
                $activeBirds = DB::table('poultry_batches')
                    ->where('farm_id', $farm->id)
                    ->where('status', 'active')
                    ->sum('current_quantity');
                    
                if ($farm->total_capacity > 0) {
                    $totalUtilization += ($activeBirds / $farm->total_capacity) * 100;
                }
            }
            $avgUtilization = $totalUtilization / $farms->count();
        }
        
        return view('poultry.farms.create', compact(
            'managers',
            'totalFarms',
            'totalHouses',
            'totalCapacity',
            'avgUtilization'
        ));
    }

    /**
     * Store a newly created farm in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:poultry_farms,code',
            'location' => 'required|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'total_capacity' => 'required|integer|min:0',
            'farm_type' => 'required|in:broiler,layer,mixed',
            'manager_id' => 'nullable|exists:employees,id',
            'status' => 'required|in:active,inactive,maintenance',
            'established_date' => 'nullable|date',
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'description' => 'nullable|string',
        ]);

        $validated['created_by'] = Auth::id();

        $farm = PoultryFarm::create($validated);

        return redirect()->route('poultry.farms.show', $farm)
                        ->with('success', 'Farm created successfully.');
    }

    /**
     * Display the specified farm.
     */
    public function show(PoultryFarm $farm)
    {
        $farm->load(['manager', 'houses', 'cycles' => function($query) {
            $query->latest()->take(5);
        }]);

        $stats = [
            'total_houses' => $farm->houses->count(),
            'occupied_houses' => $farm->houses()->occupied()->count(),
            'available_capacity' => $farm->available_capacity,
            'utilization_rate' => $farm->utilization_rate,
            'active_batches' => $farm->batches()->active()->count(),
            'total_birds' => $farm->batches()->active()->sum('current_quantity'),
        ];

        return view('poultry.farms.show', compact('farm', 'stats'));
    }

    /**
     * Show the form for editing the specified farm.
     */
    public function edit(PoultryFarm $farm)
    {
        $managers = Employee::active()->get();
        return view('poultry.farms.edit', compact('farm', 'managers'));
    }

    /**
     * Update the specified farm in storage.
     */
    public function update(Request $request, PoultryFarm $farm)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:poultry_farms,code,' . $farm->id,
            'location' => 'required|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'total_capacity' => 'required|integer|min:0',
            'farm_type' => 'required|in:broiler,layer,mixed',
            'manager_id' => 'nullable|exists:employees,id',
            'status' => 'required|in:active,inactive,maintenance',
            'established_date' => 'nullable|date',
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'description' => 'nullable|string',
        ]);

        $validated['updated_by'] = Auth::id();

        $farm->update($validated);

        return redirect()->route('poultry.farms.show', $farm)
                        ->with('success', 'Farm updated successfully.');
    }

    /**
     * Remove the specified farm from storage.
     */
    public function destroy(PoultryFarm $farm)
    {
        // Check if farm has active operations
        if ($farm->batches()->active()->exists()) {
            return back()->with('error', 'Cannot delete farm with active batches.');
        }

        $farm->delete();

        return redirect()->route('poultry.farms.index')
                        ->with('success', 'Farm deleted successfully.');
    }

    /**
     * Display farm dashboard with analytics.
     */
    public function dashboard(PoultryFarm $farm)
    {
        $farm->load(['houses', 'batches' => function($query) {
            $query->active();
        }]);

        // Get statistics
        $stats = [
            'total_capacity' => $farm->total_capacity,
            'available_capacity' => $farm->available_capacity,
            'utilization_rate' => $farm->utilization_rate,
            'total_houses' => $farm->houses->count(),
            'occupied_houses' => $farm->houses()->occupied()->count(),
            'active_batches' => $farm->batches->count(),
            'total_birds' => $farm->batches->sum('current_quantity'),
            'total_mortality_rate' => $farm->batches->avg('mortality_rate'),
        ];

        // Recent activities
        $recentBatches = $farm->batches()->latest()->take(5)->get();
        $recentCycles = $farm->cycles()->latest()->take(5)->get();

        return view('poultry.farms.dashboard', compact('farm', 'stats', 'recentBatches', 'recentCycles'));
    }

    /**
     * Get farm performance report.
     */
    public function performance(PoultryFarm $farm, Request $request)
    {
        $startDate = $request->input('start_date', now()->subMonth());
        $endDate = $request->input('end_date', now());

        $batches = $farm->batches()
            ->whereBetween('placement_date', [$startDate, $endDate])
            ->with(['dailyRecords', 'costs'])
            ->get();

        $performance = [
            'total_batches' => $batches->count(),
            'total_birds_placed' => $batches->sum('initial_quantity'),
            'total_birds_current' => $batches->sum('current_quantity'),
            'average_mortality_rate' => $batches->avg('mortality_rate'),
            'average_fcr' => $batches->avg(function($batch) {
                return $batch->dailyRecords->avg('fcr');
            }),
            'total_feed_cost' => $batches->sum(function($batch) {
                return $batch->getTotalFeedCost();
            }),
            'total_medication_cost' => $batches->sum(function($batch) {
                return $batch->getTotalMedicationCost();
            }),
        ];

        return view('poultry.farms.performance', compact('farm', 'performance', 'startDate', 'endDate'));
    }
}
