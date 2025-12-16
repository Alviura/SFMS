<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\ProductionCycle;
use App\Models\PoultryFarm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductionCycleController extends Controller
{
    public function index(Request $request)
    {
        $query = ProductionCycle::with(['farm']);

        if ($request->has('farm_id')) {
            $query->where('farm_id', $request->farm_id);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $cycles = $query->latest()->paginate(20);
        $farms = PoultryFarm::active()->get();

        return view('poultry.cycles.index', compact('cycles', 'farms'));
    }

    public function create()
    {
        $farms = PoultryFarm::active()->get();
        
        // Get statistics for the create page
        $totalCycles = ProductionCycle::count();
        $activeCycles = ProductionCycle::where('status', 'active')->count();
        $plannedCycles = ProductionCycle::where('status', 'planned')->count();
        
        // Calculate total birds from active/planned cycles
        $cycles = ProductionCycle::whereIn('status', ['planned', 'active'])->with('batches')->get();
        $totalTargetBirds = $cycles->sum(function($cycle) {
            return $cycle->batches->sum('initial_quantity');
        });
        
        return view('poultry.cycles.create', compact(
            'farms',
            'totalCycles',
            'activeCycles',
            'plannedCycles',
            'totalTargetBirds'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'farm_id' => 'required|exists:poultry_farms,id',
            'cycle_name' => 'required|string|max:255',
            'cycle_number' => 'required|string|max:50',
            'start_date' => 'required|date',
            'expected_end_date' => 'nullable|date|after:start_date',
            'cycle_type' => 'required|in:broiler,layer,mixed',
            'status' => 'required|in:planned,active,completed,cancelled',
            'notes' => 'nullable|string',
        ]);

        // Map cycle_type to production_type (database column name)
        $validated['production_type'] = $validated['cycle_type'];
        unset($validated['cycle_type']);
        
        $validated['created_by'] = Auth::id();
        $cycle = ProductionCycle::create($validated);

        return redirect()->route('poultry.cycles.show', $cycle)
                        ->with('success', 'Production cycle created successfully.');
    }

    public function show(ProductionCycle $cycle)
    {
        $cycle->load(['farm', 'batches']);

        $stats = [
            'total_batches' => $cycle->batches->count(),
            'active_batches' => $cycle->batches()->active()->count(),
            'total_birds' => $cycle->batches->sum('current_quantity'),
            'target_quantity' => $cycle->target_quantity,
            'completion_percentage' => $cycle->target_quantity > 0 
                ? ($cycle->batches->sum('current_quantity') / $cycle->target_quantity) * 100 
                : 0,
        ];

        return view('poultry.cycles.show', compact('cycle', 'stats'));
    }

    public function edit(ProductionCycle $cycle)
    {
        $farms = PoultryFarm::active()->get();
        return view('poultry.cycles.edit', compact('cycle', 'farms'));
    }

    public function update(Request $request, ProductionCycle $cycle)
    {
        $validated = $request->validate([
            'cycle_name' => 'required|string|max:255',
            'cycle_number' => 'required|string|max:50',
            'start_date' => 'required|date',
            'expected_end_date' => 'nullable|date|after:start_date',
            'target_quantity' => 'required|integer|min:1',
            'cycle_type' => 'required|in:broiler,layer,mixed',
            'status' => 'required|in:planned,active,completed,cancelled',
            'notes' => 'nullable|string',
        ]);

        $validated['updated_by'] = Auth::id();
        $cycle->update($validated);

        return redirect()->route('poultry.cycles.show', $cycle)
                        ->with('success', 'Production cycle updated successfully.');
    }

    public function destroy(ProductionCycle $cycle)
    {
        if ($cycle->batches()->exists()) {
            return back()->with('error', 'Cannot delete cycle with associated batches.');
        }

        $cycle->delete();

        return redirect()->route('poultry.cycles.index')
                        ->with('success', 'Production cycle deleted successfully.');
    }

    public function complete(ProductionCycle $cycle)
    {
        $cycle->status = 'completed';
        $cycle->actual_end_date = now();
        $cycle->save();

        return back()->with('success', 'Production cycle marked as completed.');
    }
}
