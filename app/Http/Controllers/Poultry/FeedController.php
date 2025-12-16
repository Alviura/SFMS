<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\PoultryFeed;
use App\Models\PoultryWarehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FeedController extends Controller
{
    /**
     * Display a listing of feeds.
     */
    public function index(Request $request)
    {
        $query = PoultryFeed::with(['warehouse']);

        // Filter by feed type
        if ($request->has('feed_type')) {
            $query->where('feed_type', $request->feed_type);
        }

        // Filter by supplier
        if ($request->has('supplier')) {
            $query->where('supplier', 'like', '%' . $request->supplier . '%');
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $feeds = $query->latest()->paginate(20);
        $warehouses = PoultryWarehouse::active()->get();

        return view('poultry.feeds.index', compact('feeds', 'warehouses'));
    }

    /**
     * Show the form for creating a new feed.
     */
    public function create()
    {
        $warehouses = PoultryWarehouse::active()->get();
        return view('poultry.feeds.create', compact('warehouses'));
    }

    /**
     * Store a newly created feed.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:poultry_feeds,code',
            'feed_type' => 'required|in:starter,grower,finisher,layer,breeder',
            'protein_percentage' => 'nullable|numeric|min:0|max:100',
            'energy_kcal_per_kg' => 'nullable|numeric|min:0',
            'fiber_percentage' => 'nullable|numeric|min:0|max:100',
            'fat_percentage' => 'nullable|numeric|min:0|max:100',
            'calcium_percentage' => 'nullable|numeric|min:0|max:100',
            'phosphorus_percentage' => 'nullable|numeric|min:0|max:100',
            'unit_of_measure' => 'required|in:kg,bag,ton',
            'cost_per_unit' => 'required|numeric|min:0',
            'supplier' => 'nullable|string|max:255',
            'manufacturer' => 'nullable|string|max:255',
            'batch_number' => 'nullable|string|max:100',
            'manufacturing_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after:manufacturing_date',
            'warehouse_id' => 'required|exists:poultry_warehouses,id',
            'quantity_in_stock' => 'required|numeric|min:0',
            'reorder_level' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $validated['created_by'] = Auth::id();

        $feed = PoultryFeed::create($validated);

        return redirect()->route('poultry.feeds.show', $feed)
                        ->with('success', 'Feed created successfully.');
    }

    /**
     * Display the specified feed.
     */
    public function show(PoultryFeed $feed)
    {
        $feed->load(['warehouse', 'issuances' => function($query) {
            $query->latest()->take(10);
        }]);

        $stats = [
            'quantity_in_stock' => $feed->quantity_in_stock,
            'reorder_level' => $feed->reorder_level,
            'needs_reorder' => $feed->quantity_in_stock <= ($feed->reorder_level ?? 0),
            'total_issued' => $feed->issuances()->sum('quantity_issued'),
            'stock_value' => $feed->quantity_in_stock * $feed->cost_per_unit,
        ];

        return view('poultry.feeds.show', compact('feed', 'stats'));
    }

    /**
     * Show the form for editing the specified feed.
     */
    public function edit(PoultryFeed $feed)
    {
        $warehouses = PoultryWarehouse::active()->get();
        return view('poultry.feeds.edit', compact('feed', 'warehouses'));
    }

    /**
     * Update the specified feed.
     */
    public function update(Request $request, PoultryFeed $feed)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:poultry_feeds,code,' . $feed->id,
            'feed_type' => 'required|in:starter,grower,finisher,layer,breeder',
            'protein_percentage' => 'nullable|numeric|min:0|max:100',
            'energy_kcal_per_kg' => 'nullable|numeric|min:0',
            'fiber_percentage' => 'nullable|numeric|min:0|max:100',
            'fat_percentage' => 'nullable|numeric|min:0|max:100',
            'calcium_percentage' => 'nullable|numeric|min:0|max:100',
            'phosphorus_percentage' => 'nullable|numeric|min:0|max:100',
            'unit_of_measure' => 'required|in:kg,bag,ton',
            'cost_per_unit' => 'required|numeric|min:0',
            'supplier' => 'nullable|string|max:255',
            'manufacturer' => 'nullable|string|max:255',
            'batch_number' => 'nullable|string|max:100',
            'manufacturing_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after:manufacturing_date',
            'warehouse_id' => 'required|exists:poultry_warehouses,id',
            'reorder_level' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $validated['updated_by'] = Auth::id();
        $feed->update($validated);

        return redirect()->route('poultry.feeds.show', $feed)
                        ->with('success', 'Feed updated successfully.');
    }

    /**
     * Remove the specified feed.
     */
    public function destroy(PoultryFeed $feed)
    {
        if ($feed->quantity_in_stock > 0) {
            return back()->with('error', 'Cannot delete feed with stock remaining.');
        }

        $feed->delete();

        return redirect()->route('poultry.feeds.index')
                        ->with('success', 'Feed deleted successfully.');
    }

    /**
     * Adjust stock quantity.
     */
    public function adjustStock(Request $request, PoultryFeed $feed)
    {
        $validated = $request->validate([
            'adjustment_type' => 'required|in:increase,decrease',
            'quantity' => 'required|numeric|min:0',
            'reason' => 'required|string|max:500',
            'reference_number' => 'nullable|string|max:100',
        ]);

        DB::beginTransaction();
        try {
            if ($validated['adjustment_type'] === 'increase') {
                $feed->quantity_in_stock += $validated['quantity'];
            } else {
                if ($feed->quantity_in_stock < $validated['quantity']) {
                    return back()->with('error', 'Insufficient stock for this adjustment.');
                }
                $feed->quantity_in_stock -= $validated['quantity'];
            }

            $feed->last_stock_update = now();
            $feed->save();

            // Log the adjustment
            activity()
                ->performedOn($feed)
                ->causedBy(Auth::user())
                ->withProperties([
                    'adjustment_type' => $validated['adjustment_type'],
                    'quantity' => $validated['quantity'],
                    'reason' => $validated['reason'],
                    'reference_number' => $validated['reference_number'] ?? null,
                    'old_stock' => $feed->quantity_in_stock - ($validated['adjustment_type'] === 'increase' ? $validated['quantity'] : -$validated['quantity']),
                    'new_stock' => $feed->quantity_in_stock,
                ])
                ->log('stock_adjustment');

            DB::commit();

            return back()->with('success', 'Stock adjusted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to adjust stock: ' . $e->getMessage());
        }
    }

    /**
     * Get feeds needing reorder.
     */
    public function reorderList()
    {
        $feeds = PoultryFeed::whereColumn('quantity_in_stock', '<=', 'reorder_level')
                           ->orWhereNull('reorder_level')
                           ->with(['warehouse'])
                           ->get();

        return view('poultry.feeds.reorder-list', compact('feeds'));
    }

    /**
     * Get expiring feeds.
     */
    public function expiringFeeds(Request $request)
    {
        $days = $request->input('days', 30);
        
        $feeds = PoultryFeed::whereNotNull('expiry_date')
                           ->where('expiry_date', '<=', now()->addDays($days))
                           ->where('expiry_date', '>=', now())
                           ->with(['warehouse'])
                           ->orderBy('expiry_date')
                           ->get();

        return view('poultry.feeds.expiring', compact('feeds', 'days'));
    }
}
