<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\PoultryBatch;
use App\Models\PoultryFarm;
use App\Models\PoultryHouse;
use App\Models\ProductionCycle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BatchController extends Controller
{
    /**
     * Display a listing of batches.
     */
    public function index(Request $request)
    {
        $query = PoultryBatch::with(['farm', 'house', 'cycle']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by batch type
        if ($request->has('batch_type')) {
            $query->where('batch_type', $request->batch_type);
        }

        // Filter by farm
        if ($request->has('farm_id')) {
            $query->where('farm_id', $request->farm_id);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('batch_number', 'like', "%{$search}%");
        }

        $batches = $query->latest()->paginate(20);
        $farms = PoultryFarm::active()->get();

        return view('poultry.batches.index', compact('batches', 'farms'));
    }

    /**
     * Show the form for creating a new batch.
     */
    public function create()
    {
        $farms = PoultryFarm::active()->get();
        $houses = PoultryHouse::available()->get();
        $cycles = ProductionCycle::active()->get();

        return view('poultry.batches.create', compact('farms', 'houses', 'cycles'));
    }

    /**
     * Store a newly created batch.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'batch_number' => 'required|string|max:50|unique:poultry_batches,batch_number',
            'production_cycle_id' => 'nullable|exists:production_cycles,id',
            'farm_id' => 'required|exists:poultry_farms,id',
            'house_id' => 'required|exists:poultry_houses,id',
            'batch_type' => 'required|in:broiler,layer',
            'breed' => 'required|string|max:100',
            'chick_source' => 'nullable|string|max:255',
            'supplier_name' => 'nullable|string|max:255',
            'initial_quantity' => 'required|integer|min:1',
            'placement_date' => 'required|date',
            'expected_harvest_date' => 'nullable|date|after:placement_date',
            'cost_per_chick' => 'nullable|numeric|min:0',
            'vaccination_program' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // Map form fields to database fields and set defaults
            $validated['cycle_id'] = $validated['production_cycle_id'] ?? null;
            $validated['source'] = $validated['chick_source'] ?? 'hatchery';
            $validated['age_at_placement'] = 1; // Default age at placement (1 day old)
            $validated['chick_cost_per_unit'] = $validated['cost_per_chick'] ?? 0;

            // Remove form-specific fields that are not in the database
            unset($validated['production_cycle_id'], $validated['chick_source'], $validated['cost_per_chick']);

            // Calculate total chick cost
            $validated['total_chick_cost'] = $validated['initial_quantity'] * $validated['chick_cost_per_unit'];
            $validated['current_quantity'] = $validated['initial_quantity'];
            $validated['status'] = 'active';
            $validated['created_by'] = Auth::id();

            $batch = PoultryBatch::create($validated);

            // Update house occupancy
            $house = PoultryHouse::find($validated['house_id']);
            $house->updateOccupancy($validated['initial_quantity']);

            DB::commit();

            return redirect()->route('poultry.batches.show', $batch)
                            ->with('success', 'Batch created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to create batch: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified batch.
     */
    public function show(PoultryBatch $batch)
    {
        $batch->load(['farm', 'house', 'cycle', 'dailyRecords' => function($query) {
            $query->latest()->take(7);
        }]);

        $stats = [
            'current_age' => $batch->current_age,
            'survival_rate' => $batch->survival_rate,
            'mortality_count' => $batch->total_mortality,
            'mortality_rate' => $batch->mortality_rate,
            'total_feed_cost' => $batch->getTotalFeedCost(),
            'total_medication_cost' => $batch->getTotalMedicationCost(),
            'average_fcr' => $batch->getAverageFCR(),
        ];

        return view('poultry.batches.show', compact('batch', 'stats'));
    }

    /**
     * Show the form for editing the specified batch.
     */
    public function edit(PoultryBatch $batch)
    {
        $farms = PoultryFarm::active()->get();
        $houses = PoultryHouse::where('farm_id', $batch->farm_id)->get();
        $cycles = ProductionCycle::active()->get();

        return view('poultry.batches.edit', compact('batch', 'farms', 'houses', 'cycles'));
    }

    /**
     * Update the specified batch.
     */
    public function update(Request $request, PoultryBatch $batch)
    {
        $validated = $request->validate([
            'batch_number' => 'required|string|max:50|unique:poultry_batches,batch_number,' . $batch->id,
            'cycle_id' => 'required|exists:production_cycles,id',
            'breed' => 'required|string|max:100',
            'source' => 'required|in:hatchery,external_farm,own_hatchery',
            'supplier_name' => 'nullable|string|max:255',
            'expected_harvest_date' => 'nullable|date',
            'vaccination_program' => 'nullable|string',
            'status' => 'required|in:active,completed,harvested,sold',
            'notes' => 'nullable|string',
        ]);

        $batch->update($validated);

        return redirect()->route('poultry.batches.show', $batch)
                        ->with('success', 'Batch updated successfully.');
    }

    /**
     * Remove the specified batch.
     */
    public function destroy(PoultryBatch $batch)
    {
        if ($batch->status === 'active') {
            return back()->with('error', 'Cannot delete an active batch.');
        }

        $batch->delete();

        return redirect()->route('poultry.batches.index')
                        ->with('success', 'Batch deleted successfully.');
    }

    /**
     * Display batch dashboard.
     */
    public function dashboard(PoultryBatch $batch)
    {
        $batch->load(['farm', 'house', 'cycle', 'dailyRecords', 'eggCollections', 'healthRecords']);

        $recentRecords = $batch->dailyRecords()->latest()->take(10)->get();
        $recentEggs = $batch->eggCollections()->latest()->take(10)->get();
        $upcomingVaccinations = $batch->vaccinationSchedules()
            ->where('status', 'scheduled')
            ->where('vaccination_date', '>=', now())
            ->orderBy('vaccination_date')
            ->take(5)
            ->get();

        $stats = [
            'current_age' => $batch->current_age,
            'current_quantity' => $batch->current_quantity,
            'survival_rate' => $batch->survival_rate,
            'average_fcr' => $batch->getAverageFCR(),
            'total_cost' => $batch->costs()->sum('total_cost'),
            'cost_per_bird' => $batch->current_quantity > 0 
                ? $batch->costs()->sum('total_cost') / $batch->current_quantity 
                : 0,
        ];

        return view('poultry.batches.dashboard', compact('batch', 'stats', 'recentRecords', 'recentEggs', 'upcomingVaccinations'));
    }

    /**
     * Update mortality for a batch.
     */
    public function updateMortality(Request $request, PoultryBatch $batch)
    {
        $validated = $request->validate([
            'mortality_count' => 'required|integer|min:1',
            'reason' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $batch->total_mortality += $validated['mortality_count'];
            $batch->updateCurrentQuantity();
            $batch->calculateMortalityRate();

            DB::commit();

            return back()->with('success', 'Mortality recorded successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to record mortality: ' . $e->getMessage());
        }
    }

    /**
     * Complete a batch (mark as ready for harvest).
     */
    public function complete(PoultryBatch $batch)
    {
        if ($batch->status !== 'active') {
            return back()->with('error', 'Only active batches can be completed.');
        }

        $batch->status = 'completed';
        $batch->save();

        return back()->with('success', 'Batch marked as completed.');
    }
}
