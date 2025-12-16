<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\PoultryWarehouse;
use App\Models\PoultryFarm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WarehouseController extends Controller
{
    public function index(Request $request)
    {
        $query = PoultryWarehouse::with(['farm']);

        if ($request->has('farm_id')) {
            $query->where('farm_id', $request->farm_id);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('warehouse_name', 'like', "%{$search}%")
                  ->orWhere('warehouse_code', 'like', "%{$search}%");
            });
        }

        $warehouses = $query->latest()->paginate(20);
        $farms = PoultryFarm::active()->get();

        return view('poultry.warehouses.index', compact('warehouses', 'farms'));
    }

    public function create()
    {
        $farms = PoultryFarm::active()->get();
        return view('poultry.warehouses.create', compact('farms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'farm_id' => 'required|exists:poultry_farms,id',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:poultry_warehouses,warehouse_code',
            'location' => 'nullable|string|max:255',
            'total_capacity' => 'required|numeric|min:0',
            'warehouse_type' => 'required|in:feed,medication,equipment,eggs,general',
            'temperature_controlled' => 'nullable|boolean',
            'humidity_controlled' => 'nullable|boolean',
            'security_level' => 'nullable|in:basic,medium,high',
            'status' => 'required|in:active,inactive,maintenance',
            'manager_id' => 'nullable|exists:employees,id',
            'description' => 'nullable|string',
        ]);

        $validated['warehouse_code'] = $request->code;
        $validated['warehouse_name'] = $request->name;
        $validated['created_by'] = Auth::id();

        $warehouse = PoultryWarehouse::create($validated);

        return redirect()->route('poultry.warehouses.index')
                        ->with('success', 'Warehouse created successfully.');
    }

    public function show(PoultryWarehouse $warehouse)
    {
        $warehouse->load(['farm', 'feeds', 'inventory']);

        $stats = [
            'capacity' => $warehouse->capacity,
            'current_stock' => $warehouse->current_stock,
            'utilization_rate' => $warehouse->utilization_rate,
            'available_capacity' => $warehouse->available_capacity,
            'total_items' => $warehouse->feeds->count() + $warehouse->inventory->count(),
        ];

        return view('poultry.warehouses.show', compact('warehouse', 'stats'));
    }

    public function edit(PoultryWarehouse $warehouse)
    {
        $farms = PoultryFarm::active()->get();
        return view('poultry.warehouses.edit', compact('warehouse', 'farms'));
    }

    public function update(Request $request, PoultryWarehouse $warehouse)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:poultry_warehouses,warehouse_code,' . $warehouse->id,
            'location' => 'nullable|string|max:255',
            'total_capacity' => 'required|numeric|min:0',
            'warehouse_type' => 'required|in:feed,medication,equipment,eggs,general',
            'temperature_controlled' => 'nullable|boolean',
            'humidity_controlled' => 'nullable|boolean',
            'security_level' => 'nullable|in:basic,medium,high',
            'status' => 'required|in:active,inactive,maintenance',
            'manager_id' => 'nullable|exists:employees,id',
            'description' => 'nullable|string',
        ]);

        $validated['warehouse_code'] = $request->code;
        $validated['warehouse_name'] = $request->name;

        $warehouse->update($validated);

        return redirect()->route('poultry.warehouses.index')
                        ->with('success', 'Warehouse updated successfully.');
    }

    public function destroy(PoultryWarehouse $warehouse)
    {
        if ($warehouse->current_stock > 0) {
            return back()->with('error', 'Cannot delete warehouse with stock.');
        }

        $warehouse->delete();

        return redirect()->route('poultry.warehouses.index')
                        ->with('success', 'Warehouse deleted successfully.');
    }

    public function inventory(PoultryWarehouse $warehouse)
    {
        $feeds = $warehouse->feeds()->with(['issuances'])->get();
        $inventory = $warehouse->inventory()->with(['transactions'])->get();

        return view('poultry.warehouses.inventory', compact('warehouse', 'feeds', 'inventory'));
    }
}
