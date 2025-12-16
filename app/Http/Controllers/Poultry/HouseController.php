<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\PoultryHouse;
use App\Models\PoultryFarm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HouseController extends Controller
{
public function index(Request $request)
{
    // --- START OF MODIFIED AJAX BLOCK ---
    // Handle AJAX requests for house dropdowns (check for AJAX header)
    // We now load ALL active houses and include farm information.
    if ($request->ajax() || $request->wantsJson()) {
        $houses = PoultryHouse::with('farm') // Eager load the farm relationship
                             ->where('status', 'active')
                             ->orderBy('name')
                             ->get(['id', 'name', 'house_number', 'capacity', 'farm_id']); // Include farm_id for relation

        return response()->json($houses->map(function($house) {
            // Get farm name, default to 'N/A' if relation doesn't exist
            $farmName = $house->farm ? $house->farm->name : 'N/A';
            
            return [
                'id' => $house->id,
                // Include Farm Name in the display for clarity
                'house_name' => $house->name . ' (' . $house->house_number . ') - ' . $farmName,
                'capacity' => $house->capacity
            ];
        }));
    }
    // --- END OF MODIFIED AJAX BLOCK ---

    $query = PoultryHouse::with(['farm', 'currentBatch']);

    // Filter by farm
    if ($request->filled('farm_id')) {
        $query->where('farm_id', $request->farm_id);
    }

    // Filter by status
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Filter by type (support both 'type' and 'house_type' parameter names)
    if ($request->filled('type')) {
        $query->where('house_type', $request->type);
    } elseif ($request->filled('house_type')) {
        $query->where('house_type', $request->house_type);
    }

    // Search by name or number
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('house_number', 'like', "%{$search}%");
        });
    }

    $houses = $query->latest()->paginate(20);
    $farms = PoultryFarm::active()->get();

    // Calculate summary statistics
    $allHouses = PoultryHouse::query();

    // Apply same filters to statistics
    if ($request->filled('farm_id')) {
        $allHouses->where('farm_id', $request->farm_id);
    }
    if ($request->filled('status')) {
        $allHouses->where('status', $request->status);
    }
    if ($request->filled('type')) {
        $allHouses->where('house_type', $request->type);
    }
    if ($request->filled('search')) {
        $search = $request->search;
        $allHouses->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('house_number', 'like', "%{$search}%");
        });
    }

    $availableHouses = (clone $allHouses)->where('status', 'active')
                                        ->where('current_occupancy', '<', DB::raw('capacity'))
                                        ->count();

    $occupiedHouses = (clone $allHouses)->where('status', 'active')
                                        ->where('current_occupancy', '>', 0)
                                        ->count();

    // Calculate average occupancy
    $housesWithCapacity = (clone $allHouses)->where('capacity', '>', 0)->get();
    $averageOccupancy = 0;

    if ($housesWithCapacity->count() > 0) {
        $totalOccupancyRate = $housesWithCapacity->sum(function($house) {
            return $house->capacity > 0 ? ($house->current_occupancy / $house->capacity) * 100 : 0;
        });
        $averageOccupancy = $totalOccupancyRate / $housesWithCapacity->count();
    }

    return view('poultry.houses.index', compact('houses', 'farms', 'availableHouses', 'occupiedHouses', 'averageOccupancy'));
}
    /**
     * Display a listing of houses.
     */
    // public function index(Request $request)
    // {
    //     // Handle AJAX requests for house dropdowns (check for farm_id parameter or AJAX header)
    //     if (($request->ajax() || $request->wantsJson()) && $request->filled('farm_id')) {
    //         $houses = PoultryHouse::where('farm_id', $request->farm_id)
    //                             ->where('status', 'active')
    //                             ->orderBy('name')
    //                             ->get(['id', 'name', 'house_number', 'capacity']);

    //         return response()->json($houses->map(function($house) {
    //             return [
    //                 'id' => $house->id,
    //                 'house_name' => $house->name . ' (' . $house->house_number . ')',
    //                 'capacity' => $house->capacity
    //             ];
    //         }));
    //     }

    //     $query = PoultryHouse::with(['farm', 'currentBatch']);

    //     // Filter by farm
    //     if ($request->filled('farm_id')) {
    //         $query->where('farm_id', $request->farm_id);
    //     }

    //     // Filter by status
    //     if ($request->filled('status')) {
    //         $query->where('status', $request->status);
    //     }

    //     // Filter by type (support both 'type' and 'house_type' parameter names)
    //     if ($request->filled('type')) {
    //         $query->where('house_type', $request->type);
    //     } elseif ($request->filled('house_type')) {
    //         $query->where('house_type', $request->house_type);
    //     }

    //     // Search by name or number
    //     if ($request->filled('search')) {
    //         $search = $request->search;
    //         $query->where(function($q) use ($search) {
    //             $q->where('name', 'like', "%{$search}%")
    //               ->orWhere('house_number', 'like', "%{$search}%");
    //         });
    //     }

    //     $houses = $query->latest()->paginate(20);
    //     $farms = PoultryFarm::active()->get();

    //     // Calculate summary statistics
    //     $allHouses = PoultryHouse::query();

    //     // Apply same filters to statistics
    //     if ($request->filled('farm_id')) {
    //         $allHouses->where('farm_id', $request->farm_id);
    //     }
    //     if ($request->filled('status')) {
    //         $allHouses->where('status', $request->status);
    //     }
    //     if ($request->filled('type')) {
    //         $allHouses->where('house_type', $request->type);
    //     }
    //     if ($request->filled('search')) {
    //         $search = $request->search;
    //         $allHouses->where(function($q) use ($search) {
    //             $q->where('name', 'like', "%{$search}%")
    //               ->orWhere('house_number', 'like', "%{$search}%");
    //         });
    //     }

    //     $availableHouses = (clone $allHouses)->where('status', 'active')
    //                                          ->where('current_occupancy', '<', DB::raw('capacity'))
    //                                          ->count();

    //     $occupiedHouses = (clone $allHouses)->where('status', 'active')
    //                                         ->where('current_occupancy', '>', 0)
    //                                         ->count();

    //     // Calculate average occupancy
    //     $housesWithCapacity = (clone $allHouses)->where('capacity', '>', 0)->get();
    //     $averageOccupancy = 0;

    //     if ($housesWithCapacity->count() > 0) {
    //         $totalOccupancyRate = $housesWithCapacity->sum(function($house) {
    //             return $house->capacity > 0 ? ($house->current_occupancy / $house->capacity) * 100 : 0;
    //         });
    //         $averageOccupancy = $totalOccupancyRate / $housesWithCapacity->count();
    //     }

    //     return view('poultry.houses.index', compact('houses', 'farms', 'availableHouses', 'occupiedHouses', 'averageOccupancy'));
    // }

    /**
     * Show the form for creating a new house.
     */
    public function create()
    {
        $farms = PoultryFarm::active()->get();
        
        // Get statistics for the create page
        $totalHouses = PoultryHouse::count();
        $activeHouses = PoultryHouse::where('status', 'active')->count();
        $totalCapacity = PoultryHouse::sum('capacity');
        
        // Calculate average occupancy
        $houses = PoultryHouse::all();
        $avgOccupancy = 0;
        
        if ($houses->count() > 0) {
            $totalOccupancyRate = 0;
            foreach ($houses as $house) {
                // Calculate occupancy rate for each house
                if ($house->capacity > 0) {
                    $totalOccupancyRate += ($house->current_occupancy / $house->capacity) * 100;
                }
            }
            $avgOccupancy = $totalOccupancyRate / $houses->count();
        }
        
        return view('poultry.houses.create', compact(
            'farms',
            'totalHouses',
            'activeHouses',
            'totalCapacity',
            'avgOccupancy'
        ));
    }

    /**
     * Store a newly created house.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'farm_id' => 'required|exists:poultry_farms,id',
            'name' => 'required|string|max:255',
            'house_number' => 'required|string|max:50',
            'house_type' => 'required|in:broiler,layer,breeder,chick',
            'capacity' => 'required|integer|min:1',
            'length' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'height' => 'nullable|numeric|min:0',
            'construction_date' => 'nullable|date',
            'last_renovation_date' => 'nullable|date',
            'ventilation_type' => 'nullable|in:natural,mechanical,mixed',
            'lighting_system' => 'nullable|in:natural,artificial,mixed',
            'flooring_type' => 'nullable|in:concrete,deep_litter,slatted,cages',
            'water_system' => 'nullable|in:nipple,bell,trough',
            'feeding_system' => 'nullable|in:manual,automatic,semi_automatic',
            'climate_control' => 'nullable|in:none,fans,evaporative,full_ac',
            'status' => 'required|in:active,inactive,maintenance,under_construction',
            'notes' => 'nullable|string',
        ]);

        // Check uniqueness within farm
        $exists = PoultryHouse::where('farm_id', $validated['farm_id'])
                              ->where('house_number', $validated['house_number'])
                              ->exists();
        
        if ($exists) {
            return back()->withInput()->with('error', 'House number already exists in this farm.');
        }

        $validated['current_occupancy'] = 0;
        $validated['created_by'] = Auth::id();

        $house = PoultryHouse::create($validated);

        return redirect()->route('poultry.houses.show', $house)
                        ->with('success', 'House created successfully.');
    }

    /**
     * Display the specified house.
     */
    public function show(PoultryHouse $house)
    {
        $house->load(['farm', 'batches' => function($query) {
            $query->active()->latest();
        }]);

        $stats = [
            'capacity' => $house->capacity,
            'current_occupancy' => $house->current_occupancy,
            'available_space' => $house->available_space,
            'occupancy_rate' => $house->occupancy_rate,
            'floor_area' => $house->floor_area,
            'active_batches' => $house->batches->count(),
        ];

        return view('poultry.houses.show', compact('house', 'stats'));
    }

    /**
     * Show the form for editing the specified house.
     */
    public function edit(PoultryHouse $house)
    {
        $farms = PoultryFarm::active()->get();
        return view('poultry.houses.edit', compact('house', 'farms'));
    }

    /**
     * Update the specified house.
     */
    public function update(Request $request, PoultryHouse $house)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'house_number' => 'required|string|max:50',
            'house_type' => 'required|in:broiler,layer,breeder,chick',
            'capacity' => 'required|integer|min:1',
            'length' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'height' => 'nullable|numeric|min:0',
            'construction_date' => 'nullable|date',
            'last_renovation_date' => 'nullable|date',
            'ventilation_type' => 'nullable|in:natural,mechanical,mixed',
            'lighting_system' => 'nullable|in:natural,artificial,mixed',
            'flooring_type' => 'nullable|in:concrete,deep_litter,slatted,cages',
            'water_system' => 'nullable|in:nipple,bell,trough',
            'feeding_system' => 'nullable|in:manual,automatic,semi_automatic',
            'climate_control' => 'nullable|in:none,fans,evaporative,full_ac',
            'status' => 'required|in:active,inactive,maintenance,under_construction',
            'notes' => 'nullable|string',
        ]);

        // Check uniqueness within farm
        $exists = PoultryHouse::where('farm_id', $house->farm_id)
                              ->where('house_number', $validated['house_number'])
                              ->where('id', '!=', $house->id)
                              ->exists();
        
        if ($exists) {
            return back()->withInput()->with('error', 'House number already exists in this farm.');
        }

        $validated['updated_by'] = Auth::id();
        $house->update($validated);

        return redirect()->route('poultry.houses.show', $house)
                        ->with('success', 'House updated successfully.');
    }

    /**
     * Remove the specified house.
     */
    public function destroy(PoultryHouse $house)
    {
        // Check if house has active batches
        if ($house->batches()->active()->exists()) {
            return back()->with('error', 'Cannot delete house with active batches.');
        }

        $house->delete();

        return redirect()->route('poultry.houses.index')
                        ->with('success', 'House deleted successfully.');
    }

    /**
     * Update house status to maintenance.
     */
    public function maintenance(PoultryHouse $house)
    {
        if ($house->batches()->active()->exists()) {
            return back()->with('error', 'Cannot set to maintenance while housing active batches.');
        }

        $house->status = 'maintenance';
        $house->save();

        return back()->with('success', 'House set to maintenance mode.');
    }

    /**
     * Sanitize a house.
     */
    public function sanitize(Request $request, PoultryHouse $house)
    {
        $validated = $request->validate([
            'sanitization_date' => 'required|date',
            'sanitization_method' => 'required|string|max:255',
            'chemicals_used' => 'nullable|string',
            'performed_by' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $house->last_sanitization_date = $validated['sanitization_date'];
        $house->sanitization_notes = json_encode($validated);
        $house->save();

        return back()->with('success', 'Sanitization record added successfully.');
    }
}
