<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\InventoryTransaction;
use App\Models\PoultryInventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InventoryTransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = InventoryTransaction::with(['inventory.warehouse']);

        if ($request->has('inventory_id')) {
            $query->where('inventory_id', $request->inventory_id);
        }

        if ($request->has('transaction_type')) {
            $query->where('transaction_type', $request->transaction_type);
        }

        if ($request->has('start_date')) {
            $query->where('transaction_date', '>=', $request->start_date);
        }

        if ($request->has('end_date')) {
            $query->where('transaction_date', '<=', $request->end_date);
        }

        $transactions = $query->latest('transaction_date')->paginate(30);
        $inventory = PoultryInventory::all();

        return view('poultry.inventory-transactions.index', compact('transactions', 'inventory'));
    }

    public function create(Request $request)
    {
        $inventory = PoultryInventory::where('current_quantity', '>', 0)->get();

        // Pre-select inventory if inventory_id is provided
        $selectedInventory = null;
        if ($request->has('inventory_id')) {
            $selectedInventory = PoultryInventory::find($request->inventory_id);
        }

        return view('poultry.inventory-transactions.create', compact('inventory', 'selectedInventory'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'inventory_id' => 'required|exists:poultry_inventory,id',
            'transaction_type' => 'required|in:in,out,adjustment',
            'quantity' => 'required|numeric|min:0.01',
            'transaction_date' => 'required|date',
            'reference_number' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        $inventory = PoultryInventory::findOrFail($validated['inventory_id']);

        // Calculate balance after transaction
        $balanceAfter = $inventory->current_quantity;

        if ($validated['transaction_type'] === 'in') {
            $balanceAfter += $validated['quantity'];
        } elseif ($validated['transaction_type'] === 'out') {
            $balanceAfter -= $validated['quantity'];
        } elseif ($validated['transaction_type'] === 'adjustment') {
            // For adjustments, the quantity can be positive or negative
            $balanceAfter += $validated['quantity'];
        }

        // Validate stock levels for outgoing transactions
        if ($validated['transaction_type'] === 'out' && $balanceAfter < 0) {
            return back()->withInput()->with('error', 'Insufficient stock. Cannot reduce below zero.');
        }

        $validated['balance_after'] = $balanceAfter;
        $validated['total_cost'] = $validated['quantity'] * $inventory->unit_cost;
        $validated['created_by'] = Auth::id();

        $transaction = InventoryTransaction::create($validated);

        // Update inventory quantity
        $inventory->current_quantity = $balanceAfter;
        $inventory->save();

        return redirect()->route('poultry.inventory-transactions.show', $transaction)
                        ->with('success', 'Transaction recorded successfully.');
    }

    public function show(InventoryTransaction $inventoryTransaction)
    {
        $inventoryTransaction->load(['inventory.warehouse', 'creator']);

        return view('poultry.inventory-transactions.show', compact('inventoryTransaction'));
    }

    public function byInventory(PoultryInventory $inventory)
    {
        $transactions = $inventory->transactions()
            ->latest('transaction_date')
            ->paginate(30);

        $summary = [
            'total_transactions' => $transactions->total(),
            'total_in' => $inventory->transactions()->where('transaction_type', 'in')->sum('quantity'),
            'total_out' => $inventory->transactions()->where('transaction_type', 'out')->sum('quantity'),
            'total_adjustments' => $inventory->transactions()->where('transaction_type', 'adjustment')->sum('quantity'),
        ];

        return view('poultry.inventory-transactions.by-inventory', compact('inventory', 'transactions', 'summary'));
    }

    public function report(Request $request)
    {
        $startDate = $request->input('start_date', now()->subMonth());
        $endDate = $request->input('end_date', now());
        $inventoryId = $request->input('inventory_id');

        $query = InventoryTransaction::with(['inventory'])
            ->whereBetween('transaction_date', [$startDate, $endDate]);

        if ($inventoryId) {
            $query->where('inventory_id', $inventoryId);
        }

        $transactions = $query->get();

        $summary = [
            'total_transactions' => $transactions->count(),
            'by_type' => $transactions->groupBy('transaction_type')->map(function($items) {
                return [
                    'count' => $items->count(),
                    'quantity' => $items->sum('quantity'),
                    'value' => $items->sum('total_cost'),
                ];
            }),
            'total_value' => $transactions->sum('total_cost'),
        ];

        $inventory = PoultryInventory::all();

        return view('poultry.inventory-transactions.report', compact('transactions', 'summary', 'inventory', 'startDate', 'endDate'));
    }
}
