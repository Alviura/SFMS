<?php

namespace App\Http\Controllers;

use App\Models\Cow;
use App\Models\Feed;
use App\Models\FeedingRecord;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class FeedingRecordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = FeedingRecord::with(['cow', 'feed', 'user']);
        
        // Filter by cow if provided
        if ($request->has('cow_id')) {
            $query->where('cow_id', $request->cow_id);
        }
        
        // Filter by feed if provided
        if ($request->has('feed_id')) {
            $query->where('feed_id', $request->feed_id);
        }
        
        // Filter by date if provided
        if ($request->has('feeding_date')) {
            $query->whereDate('feeding_date', $request->feeding_date);
        }
        
        // Filter by date range if provided
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('feeding_date', [$request->start_date, $request->end_date]);
        }
        
        // Filter by user if provided
        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        
        // Filter by feeding time if provided
        if ($request->has('feeding_time') && $request->feeding_time) {
            $query->where('feeding_time', $request->feeding_time);
        }
        
        // Filter by consumption status if provided
        if ($request->has('was_consumed')) {
            if ($request->was_consumed === 'yes') {
                $query->where('was_consumed', true);
            } elseif ($request->was_consumed === 'no') {
                $query->where('was_consumed', false);
            }
        }
        
        // Filter by unit if provided
        if ($request->has('unit') && $request->unit) {
            $query->where('unit', $request->unit);
        }
        
        // Filter by min quantity if provided
        if ($request->has('min_quantity') && is_numeric($request->min_quantity)) {
            $query->where('quantity', '>=', $request->min_quantity);
        }
        
        // Filter by max quantity if provided
        if ($request->has('max_quantity') && is_numeric($request->max_quantity)) {
            $query->where('quantity', '<=', $request->max_quantity);
        }
        
        // Filter by notes if provided
        if ($request->has('notes') && $request->notes) {
            $query->where('notes', 'like', '%' . $request->notes . '%');
        }
        
        // Apply sorting if provided
        $sortBy = $request->input('sort_by', 'feeding_date');
        $sortDirection = $request->input('sort_direction', 'desc');
        $query->orderBy($sortBy, $sortDirection);
        
        // Paginate results with user-selected per_page value
        $perPage = $request->input('per_page', 15);
        $feedingRecords = $query->paginate($perPage);
        
        // Append query parameters to pagination links
        $feedingRecords->appends($request->except('page'));
        
        $cows = Cow::where('status', 'active')->orderBy('tag_id')->get();
        $feeds = Feed::orderBy('name')->get();
        $users = User::orderBy('name')->get();
        
        return view('feeding-records.index', compact('feedingRecords', 'cows', 'feeds', 'users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $cows = Cow::where('status', 'active')->orderBy('tag_id')->get();
        $feeds = Feed::orderBy('name')->get();
        
        $selectedCow = null;
        if ($request->has('cow_id')) {
            $selectedCow = Cow::findOrFail($request->cow_id);
        }
        
        $selectedFeed = null;
        if ($request->has('feed_id')) {
            $selectedFeed = Feed::findOrFail($request->feed_id);
        }
        
        return view('feeding-records.create', compact('cows', 'feeds', 'selectedCow', 'selectedFeed'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Manually add the unit to the request before validation
        if ($request->has('feed_id')) {
            $feed = Feed::find($request->feed_id);
            if ($feed) {
                $request->merge(['unit' => $feed->unit ?: 'kg']);
            }
        }

        $validated = $request->validate([
            'cow_id' => 'required|exists:cows,id',
            'feed_id' => 'required|exists:feeds,id',
            'feeding_date' => 'required|date',
            'quantity' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
            'feeding_time' => ['required', Rule::in(['morning', 'afternoon', 'evening'])],
            'notes' => 'nullable|string|max:500',
        ]);
        
        $validated['user_id'] = Auth::id();
        
        // Check if there's enough feed in stock
        $feed = Feed::findOrFail($request->feed_id);
        if ($feed->current_quantity < $request->quantity) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['quantity' => 'Not enough feed in stock. Available: ' . $feed->current_quantity . ' ' . $feed->unit]);
        }
        
        // Reduce the feed stock
        $feed->current_quantity -= $request->quantity;
        
        // Status field will be added in a future migration
        // Commenting out status updates for now
        // if ($feed->reorder_level && $feed->quantity_in_stock <= $feed->reorder_level) {
        //     $feed->status = 'low_stock';
        // }
        
        // if ($feed->quantity_in_stock <= 0) {
        //     $feed->status = 'out_of_stock';
        // }
        
        $feed->save();
        
        $feedingRecord = FeedingRecord::create($validated);
        
        return redirect()->route('feeding-records.show', $feedingRecord)
            ->with('success', 'Feeding record created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(FeedingRecord $feedingRecord)
    {
        $feedingRecord->load(['cow', 'feed', 'user']);

        $recentFeedingRecords = FeedingRecord::where('cow_id', $feedingRecord->cow_id)
            ->where('id', '!=', $feedingRecord->id)
            ->orderBy('feeding_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('feeding-records.show', compact('feedingRecord', 'recentFeedingRecords'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FeedingRecord $feedingRecord)
    {
        $cows = Cow::where('status', 'active')->orderBy('tag_id')->get();
        $feeds = Feed::orderBy('name')->get();
        
        return view('feeding-records.edit', compact('feedingRecord', 'cows', 'feeds'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FeedingRecord $feedingRecord)
    {
        // Manually add the unit to the request before validation
        if ($request->has('feed_id')) {
            $feed = Feed::find($request->feed_id);
            if ($feed) {
                $request->merge(['unit' => $feed->unit ?: 'kg']);
            }
        }

        $validated = $request->validate([
            'cow_id' => 'required|exists:cows,id',
            'feed_id' => 'required|exists:feeds,id',
            'feeding_date' => 'required|date',
            'quantity' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
            'feeding_time' => ['required', Rule::in(['morning', 'afternoon', 'evening'])],
            'notes' => 'nullable|string|max:500',
        ]);
        
        // If feed or quantity changed, adjust stock levels
        if ($feedingRecord->feed_id != $request->feed_id || $feedingRecord->quantity != $request->quantity) {
            // Return the original quantity to the original feed's stock
            $originalFeed = Feed::findOrFail($feedingRecord->feed_id);
            $originalFeed->current_quantity += $feedingRecord->quantity;
            
            // Status field will be added in a future migration
            // Commenting out status updates for now
            // if ($originalFeed->status == 'out_of_stock' && $originalFeed->quantity_in_stock > 0) {
            //     $originalFeed->status = 'low_stock';
            // }
            
            // if ($originalFeed->status == 'low_stock' && $originalFeed->reorder_level && $originalFeed->quantity_in_stock > $originalFeed->reorder_level) {
            //     $originalFeed->status = 'available';
            // }
            
            $originalFeed->save();
            
            // Deduct the new quantity from the new feed's stock
            $newFeed = Feed::findOrFail($request->feed_id);
            
            // Check if there's enough feed in stock
            if ($newFeed->current_quantity < $request->quantity) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['quantity' => 'Not enough feed in stock. Available: ' . $newFeed->current_quantity . ' ' . $newFeed->unit]);
            }
            
            $newFeed->current_quantity -= $request->quantity;
            
            // Status field will be added in a future migration
            // Commenting out status updates for now
            // if ($newFeed->reorder_level && $newFeed->quantity_in_stock <= $newFeed->reorder_level) {
            //     $newFeed->status = 'low_stock';
            // }
            
            // if ($newFeed->quantity_in_stock <= 0) {
            //     $newFeed->status = 'out_of_stock';
            // }
            
            $newFeed->save();
        }
        
        $feedingRecord->update($validated);
        
        return redirect()->route('feeding-records.show', $feedingRecord)
            ->with('success', 'Feeding record updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FeedingRecord $feedingRecord)
    {
        // Return the quantity to the feed's stock
        $feed = Feed::findOrFail($feedingRecord->feed_id);
        $feed->current_quantity += $feedingRecord->quantity;
        
        // Status field will be added in a future migration
        // Commenting out status updates for now
        // if ($feed->status == 'out_of_stock' && $feed->quantity_in_stock > 0) {
        //     $feed->status = 'low_stock';
        // }
        
        // if ($feed->status == 'low_stock' && $feed->reorder_level && $feed->quantity_in_stock > $feed->reorder_level) {
        //     $feed->status = 'available';
        // }
        
        $feed->save();
        
        $feedingRecord->delete();
        
        return redirect()->route('feeding-records.index')
            ->with('success', 'Feeding record deleted successfully.');
    }
}
