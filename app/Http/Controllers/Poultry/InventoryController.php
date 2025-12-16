<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\PoultryInventory;
use App\Models\PoultryWarehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = PoultryInventory::with(['warehouse']);

        if ($request->has('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        if ($request->has('item_type')) {
            $query->where('item_type', $request->item_type);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('item_name', 'like', "%{$search}%")
                  ->orWhere('item_code', 'like', "%{$search}%");
            });
        }

        $inventory = $query->latest()->paginate(30);
        $warehouses = PoultryWarehouse::active()->get();

        return view('poultry.inventory.index', compact('inventory', 'warehouses'));
    }

    public function create()
    {
        $warehouses = PoultryWarehouse::active()->get();
        return view('poultry.inventory.create', compact('warehouses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'warehouse_id' => 'required|exists:poultry_warehouses,id',
            'item_code' => 'required|string|max:50|unique:poultry_inventory,item_code',
            'item_name' => 'required|string|max:255',
            'item_type' => 'required|in:eggs,meat,processed,packaging,medication,equipment,other',
            'unit_of_measure' => 'required|string|max:50',
            'quantity' => 'required|numeric|min:0',
            'unit_cost' => 'required|numeric|min:0',
            'reorder_level' => 'nullable|numeric|min:0',
            'expiry_date' => 'nullable|date',
            'supplier' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Map quantity to current_quantity for database
        $validated['current_quantity'] = $validated['quantity'];
        unset($validated['quantity']);
        
        $validated['total_value'] = $validated['current_quantity'] * $validated['unit_cost'];
        $validated['created_by'] = Auth::id();

        $inventory = PoultryInventory::create($validated);

        return redirect()->route('poultry.inventory.show', $inventory)
                        ->with('success', 'Inventory item created successfully.');
    }

    public function show(PoultryInventory $inventory)
    {
        $inventory->load(['warehouse', 'transactions' => function($query) {
            $query->latest()->take(20);
        }]);

        $stats = [
            'quantity' => $inventory->current_quantity,
            'unit_cost' => $inventory->unit_cost,
            'total_value' => $inventory->total_value,
            'reorder_level' => $inventory->reorder_level,
            'needs_reorder' => $inventory->current_quantity <= ($inventory->reorder_level ?? 0),
        ];

        return view('poultry.inventory.show', compact('inventory', 'stats'));
    }

    public function edit(PoultryInventory $inventory)
    {
        $warehouses = PoultryWarehouse::active()->get();
        return view('poultry.inventory.edit', compact('inventory', 'warehouses'));
    }

    public function update(Request $request, PoultryInventory $inventory)
    {
        $validated = $request->validate([
            'item_code' => 'required|string|max:50|unique:poultry_inventory,item_code,' . $inventory->id,
            'item_name' => 'required|string|max:255',
            'item_type' => 'required|in:eggs,meat,processed,packaging,medication,equipment,other',
            'unit_of_measure' => 'required|string|max:50',
            'unit_cost' => 'required|numeric|min:0',
            'reorder_level' => 'nullable|numeric|min:0',
            'expiry_date' => 'nullable|date',
            'supplier' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $validated['total_value'] = $inventory->current_quantity * $validated['unit_cost'];
        $validated['updated_by'] = Auth::id();
        
        $inventory->update($validated);

        return redirect()->route('poultry.inventory.show', $inventory)
                        ->with('success', 'Inventory item updated successfully.');
    }

    public function destroy(PoultryInventory $inventory)
    {
        if ($inventory->current_quantity > 0) {
            return back()->with('error', 'Cannot delete inventory item with stock.');
        }

        $inventory->delete();

        return redirect()->route('poultry.inventory.index')
                        ->with('success', 'Inventory item deleted successfully.');
    }

    public function adjustStock(Request $request, PoultryInventory $inventory)
    {
        $validated = $request->validate([
            'transaction_type' => 'required|in:in,out,adjustment',
            'quantity' => 'required|numeric|min:0',
            'reason' => 'required|string|max:500',
            'reference_number' => 'nullable|string|max:100',
        ]);

        DB::beginTransaction();
        try {
            $oldQuantity = $inventory->current_quantity;

            if ($validated['transaction_type'] === 'in' || $validated['transaction_type'] === 'adjustment') {
                $inventory->current_quantity += $validated['quantity'];
            } else {
                if ($inventory->current_quantity < $validated['quantity']) {
                    return back()->with('error', 'Insufficient stock.');
                }
                $inventory->current_quantity -= $validated['quantity'];
            }

            $inventory->total_value = $inventory->current_quantity * $inventory->unit_cost;
            $inventory->last_stock_update = now();
            $inventory->save();

            // Create transaction record
            $inventory->transactions()->create([
                'transaction_type' => $validated['transaction_type'],
                'quantity' => $validated['quantity'],
                'unit_cost' => $inventory->unit_cost,
                'total_cost' => $validated['quantity'] * $inventory->unit_cost,
                'balance_after' => $inventory->current_quantity,
                'transaction_date' => now(),
                'reference_number' => $validated['reference_number'] ?? null,
                'notes' => $validated['reason'],
                'created_by' => Auth::id(),
            ]);

            DB::commit();

            return back()->with('success', 'Stock adjusted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to adjust stock: ' . $e->getMessage());
        }
    }

    public function reorderList()
    {
        $items = PoultryInventory::whereColumn('current_quantity', '<=', 'reorder_level')
                                ->with(['warehouse'])
                                ->get();

        return view('poultry.inventory.reorder-list', compact('items'));
    }

    public function valuationReport(Request $request)
    {
        $warehouseId = $request->input('warehouse_id');

        $query = PoultryInventory::with(['warehouse']);

        if ($warehouseId) {
            $query->where('warehouse_id', $warehouseId);
        }

        $inventory = $query->get();

        $summary = [
            'total_items' => $inventory->count(),
            'total_value' => $inventory->sum('total_value'),
            'by_type' => $inventory->groupBy('item_type')->map(function($items) {
                return [
                    'count' => $items->count(),
                    'value' => $items->sum('total_value'),
                ];
            }),
        ];

        $warehouses = PoultryWarehouse::all();

        return view('poultry.inventory.valuation-report', compact('inventory', 'summary', 'warehouses'));
    }
}
