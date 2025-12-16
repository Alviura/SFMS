<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\FeedIssuance;
use App\Models\PoultryBatch;
use App\Models\PoultryFeed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FeedIssuanceController extends Controller
{
    public function index(Request $request)
    {
        $query = FeedIssuance::with(['batch.farm', 'feed']);

        if ($request->has('batch_id')) {
            $query->where('batch_id', $request->batch_id);
        }

        if ($request->has('feed_id')) {
            $query->where('feed_id', $request->feed_id);
        }

        if ($request->has('start_date')) {
            $query->where('issuance_date', '>=', $request->start_date);
        }

        if ($request->has('end_date')) {
            $query->where('issuance_date', '<=', $request->end_date);
        }

        $issuances = $query->latest('issuance_date')->paginate(30);
        $batches = PoultryBatch::active()->get();
        $feeds = PoultryFeed::active()->get();

        return view('poultry.feed-issuances.index', compact('issuances', 'batches', 'feeds'));
    }

    public function create()
    {
        $batches = PoultryBatch::active()->get();
        $feeds = PoultryFeed::active()->get();
        
        return view('poultry.feed-issuances.create', compact('batches', 'feeds'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'batch_id' => 'required|exists:poultry_batches,id',
            'feed_id' => 'required|exists:poultry_feeds,id',
            'issuance_date' => 'required|date',
            'quantity_issued' => 'required|numeric|min:0',
            'unit_cost' => 'required|numeric|min:0',
            'issued_by' => 'nullable|string|max:255',
            'purpose' => 'nullable|in:regular_feeding,emergency,trial,other',
            'notes' => 'nullable|string',
        ]);

        $feed = PoultryFeed::findOrFail($validated['feed_id']);
        
        // Note: Stock validation is skipped because the inventory relationship is not properly set up
        // Stock should be validated through PoultryInventory records directly if needed

        DB::beginTransaction();
        try {
            $validated['total_cost'] = $validated['quantity_issued'] * $validated['unit_cost'];
            $validated['recorded_by'] = Auth::id();

            $issuance = FeedIssuance::create($validated);

            // Note: Inventory tracking for feeds is handled separately
            // The PoultryFeed model doesn't have a proper inventory relationship
            // Stock should be managed through the PoultryInventory records directly

            DB::commit();

            return redirect()->route('poultry.feed-issuances.show', $issuance)
                            ->with('success', 'Feed issuance recorded successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to record feed issuance: ' . $e->getMessage());
        }
    }

    public function show(FeedIssuance $feedIssuance)
    {
        $feedIssuance->load(['batch.farm', 'batch.house', 'feed', 'recorder']);

        return view('poultry.feed-issuances.show', compact('feedIssuance'));
    }

    public function edit(FeedIssuance $feedIssuance)
    {
        $batches = PoultryBatch::active()->get();
        $feeds = PoultryFeed::all();
        
        return view('poultry.feed-issuances.edit', compact('feedIssuance', 'batches', 'feeds'));
    }

    public function update(Request $request, FeedIssuance $feedIssuance)
    {
        $validated = $request->validate([
            'issuance_date' => 'required|date',
            'unit_cost' => 'required|numeric|min:0',
            'issued_by' => 'nullable|string|max:255',
            'purpose' => 'nullable|in:regular_feeding,emergency,trial,other',
            'notes' => 'nullable|string',
        ]);

        $validated['total_cost'] = $feedIssuance->quantity_issued * $validated['unit_cost'];
        $feedIssuance->update($validated);

        return redirect()->route('poultry.feed-issuances.show', $feedIssuance)
                        ->with('success', 'Feed issuance updated successfully.');
    }

    public function destroy(FeedIssuance $feedIssuance)
    {
        DB::beginTransaction();
        try {
            // Note: Inventory tracking for feeds is handled separately
            // The PoultryFeed model doesn't have a proper inventory relationship
            // Stock should be managed through the PoultryInventory records directly
            
            $feedIssuance->delete();

            DB::commit();

            return redirect()->route('poultry.feed-issuances.index')
                            ->with('success', 'Feed issuance deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to delete feed issuance: ' . $e->getMessage());
        }
    }

    public function byBatch(PoultryBatch $batch)
    {
        $issuances = $batch->feedIssuances()
            ->with(['feed'])
            ->latest('issuance_date')
            ->paginate(30);

        $summary = [
            'total_issuances' => $issuances->total(),
            'total_quantity' => $batch->feedIssuances()->sum('quantity_issued'),
            'total_cost' => $batch->feedIssuances()->sum('total_cost'),
        ];

        return view('poultry.feed-issuances.by-batch', compact('batch', 'issuances', 'summary'));
    }

    public function report(Request $request)
    {
        $startDate = $request->input('start_date', now()->subMonth());
        $endDate = $request->input('end_date', now());

        $issuances = FeedIssuance::with(['batch', 'feed'])
            ->whereBetween('issuance_date', [$startDate, $endDate])
            ->get();

        $summary = [
            'total_issuances' => $issuances->count(),
            'total_quantity' => $issuances->sum('quantity_issued'),
            'total_cost' => $issuances->sum('total_cost'),
            'by_feed_type' => $issuances->groupBy('feed.feed_type')->map(function($items) {
                return [
                    'quantity' => $items->sum('quantity_issued'),
                    'cost' => $items->sum('total_cost'),
                ];
            }),
        ];

        return view('poultry.feed-issuances.report', compact('issuances', 'summary', 'startDate', 'endDate'));
    }
}
