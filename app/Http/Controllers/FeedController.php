<?php

namespace App\Http\Controllers;

use App\Models\Feed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Feed::query();
        
        // Filter by name if provided
        if ($request->has('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        
        // Filter by type if provided
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }
        
        // Status field will be added in a future migration
        // Commenting out status filter for now
        // if ($request->has('status')) {
        //     $query->where('status', $request->status);
        // }
        
        $feeds = $query->latest()->paginate(15);
        
        // Prepare data for presentation
        $allFeeds = Feed::all();
        
        // Feed type distribution
        $feedTypes = $allFeeds->groupBy('type')
            ->map(function ($group) {
                return $group->count();
            });
            
        // Nutritional value comparison (top 5 feeds by protein content)
        $topFeeds = $allFeeds->sortByDesc('protein_percentage')->take(5);
        $nutritionalValues = [
            'labels' => $topFeeds->pluck('name')->toArray(),
            'protein' => $topFeeds->pluck('protein_percentage')->toArray(),
            'fat' => $topFeeds->pluck('fat_percentage')->toArray(),
            'fiber' => $topFeeds->pluck('fiber_percentage')->toArray(),
            'moisture' => $topFeeds->pluck('moisture_percentage')->toArray(),
        ];
        
        // Feed quantity and value (top 5 feeds by value)
        $topValueFeeds = $allFeeds->sortByDesc(function ($feed) {
            return $feed->current_quantity * $feed->cost_per_unit;
        })->take(5);
        
        $quantityValues = [
            'labels' => $topValueFeeds->pluck('name')->toArray(),
            'quantities' => $topValueFeeds->pluck('current_quantity')->toArray(),
            'values' => $topValueFeeds->map(function ($feed) {
                return $feed->current_quantity * $feed->cost_per_unit;
            })->toArray(),
        ];
        
        // Feed stats
        $totalFeeds = $allFeeds->count();
        $totalValue = $allFeeds->sum(function ($feed) {
            return $feed->current_quantity * $feed->cost_per_unit;
        });
        $lowStockFeeds = $allFeeds->filter(function ($feed) {
            return $feed->current_quantity < $feed->minimum_quantity;
        })->count();
        $expiredFeeds = $allFeeds->filter(function ($feed) {
            return $feed->expiry_date && $feed->expiry_date->isPast();
        })->count();
        
        return view('feeds.index', compact(
            'feeds', 
            'feedTypes', 
            'nutritionalValues', 
            'quantityValues',
            'totalFeeds',
            'totalValue',
            'lowStockFeeds',
            'expiredFeeds'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('feeds.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'nutritional_value' => 'nullable|string|max:500',
            'cost_per_unit' => 'nullable|numeric|min:0',
            'unit' => 'required|string|max:50',
            'current_quantity' => 'required|numeric|min:0',
            'minimum_quantity' => 'nullable|numeric|min:0',
            'supplier' => 'nullable|string|max:255',
            'supplier_contact' => 'nullable|string|max:255',
            'storage_location' => 'nullable|string|max:255',
            'expiry_date' => 'nullable|date',
            'protein_percentage' => 'nullable|numeric|min:0|max:100',
            'fat_percentage' => 'nullable|numeric|min:0|max:100',
            'fiber_percentage' => 'nullable|numeric|min:0|max:100',
            'moisture_percentage' => 'nullable|numeric|min:0|max:100',
            // Status field will be added in a future migration
            // 'status' => 'required|in:available,low_stock,out_of_stock,expired',
            'notes' => 'nullable|string|max:500',
        ]);
        
        // Set default values for minimum_quantity if not provided
        if (empty($validated['minimum_quantity'])) {
            $validated['minimum_quantity'] = 0;
        }
        
        $validated['created_by'] = Auth::id();
        
        $feed = Feed::create($validated);
        
        return redirect()->route('feeds.show', $feed)
            ->with('success', 'Feed created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Feed $feed)
    {
        return view('feeds.show', compact('feed'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Feed $feed)
    {
        return view('feeds.edit', compact('feed'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Feed $feed)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'nutritional_value' => 'nullable|string|max:500',
            'cost_per_unit' => 'nullable|numeric|min:0',
            'unit' => 'required|string|max:50',
            'current_quantity' => 'required|numeric|min:0',
            'minimum_quantity' => 'nullable|numeric|min:0',
            'supplier' => 'nullable|string|max:255',
            'supplier_contact' => 'nullable|string|max:255',
            'storage_location' => 'nullable|string|max:255',
            'expiry_date' => 'nullable|date',
            // Status field will be added in a future migration
            // 'status' => 'required|in:available,low_stock,out_of_stock,expired',
            'notes' => 'nullable|string|max:500',
        ]);
        
        $feed->update($validated);
        
        return redirect()->route('feeds.show', $feed)
            ->with('success', 'Feed updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Feed $feed)
    {
        $feed->delete();
        
        return redirect()->route('feeds.index')
            ->with('success', 'Feed deleted successfully.');
    }
}
