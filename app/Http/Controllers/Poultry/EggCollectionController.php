<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\EggCollection;
use App\Models\PoultryBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EggCollectionController extends Controller
{
    /**
     * Display a listing of egg collections.
     */
    public function index(Request $request)
    {
        $query = EggCollection::with(['batch.farm']);

        // Filter by batch
        if ($request->has('batch_id')) {
            $query->where('batch_id', $request->batch_id);
        }

        // Filter by date range
        if ($request->has('start_date')) {
            $query->where('collection_date', '>=', $request->start_date);
        }
        if ($request->has('end_date')) {
            $query->where('collection_date', '<=', $request->end_date);
        }

        $collections = $query->latest('collection_date')->paginate(30);
        $batches = PoultryBatch::where('batch_type', 'layer')->active()->get();

        return view('poultry.egg-collections.index', compact('collections', 'batches'));
    }

    /**
     * Show the form for creating a new egg collection.
     */
    public function create()
    {
        $batches = PoultryBatch::where('batch_type', 'layer')->active()->get();
        return view('poultry.egg-collections.create', compact('batches'));
    }

    /**
     * Store a newly created egg collection.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'batch_id' => 'required|exists:poultry_batches,id',
            'collection_date' => 'required|date',
            'collection_time' => 'nullable',
            'grade_a_count' => 'required|integer|min:0',
            'grade_b_count' => 'nullable|integer|min:0',
            'grade_c_count' => 'nullable|integer|min:0',
            'cracked_count' => 'nullable|integer|min:0',
            'double_yolk_count' => 'nullable|integer|min:0',
            'dirty_count' => 'nullable|integer|min:0',
            'total_eggs' => 'required|integer|min:0',
            'warehouse_id' => 'nullable|exists:poultry_warehouses,id',
            'average_weight_grams' => 'nullable|numeric|min:0',
            'temperature' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        // Check for duplicate record
        $exists = EggCollection::where('batch_id', $validated['batch_id'])
                              ->where('collection_date', $validated['collection_date'])
                              ->exists();
        
        if ($exists) {
            return back()->withInput()->with('error', 'Egg collection record already exists for this date.');
        }

        // Map form fields to database fields
        $data = [
            'batch_id' => $validated['batch_id'],
            'collection_date' => $validated['collection_date'],
            'collection_time' => $validated['collection_time'] ?? null,
            'grade_a_count' => $validated['grade_a_count'],
            'grade_b_count' => $validated['grade_b_count'] ?? 0,
            'grade_c_count' => $validated['grade_c_count'] ?? 0,
            'cracked_count' => $validated['cracked_count'] ?? 0,
            'double_yolk_count' => $validated['double_yolk_count'] ?? 0,
            'dirty_count' => $validated['dirty_count'] ?? 0,
            'total_eggs_collected' => $validated['total_eggs'],
            'stored_in_warehouse_id' => $validated['warehouse_id'] ?? null,
            'average_weight_grams' => $validated['average_weight_grams'] ?? null,
            'tray_count' => (int) ceil($validated['total_eggs'] / 30),
            'notes' => $validated['notes'] ?? null,
            'collected_by' => Auth::id(),
        ];

        // Calculate production rate
        $batch = PoultryBatch::find($validated['batch_id']);
        if ($batch && $batch->current_quantity > 0) {
            $data['production_rate_percent'] = round(($validated['total_eggs'] / $batch->current_quantity) * 100, 2);
        }

        $collection = EggCollection::create($data);

        return redirect()->route('poultry.egg-collections.index')
                        ->with('success', 'Egg collection record created successfully.');
    }

    /**
     * Display the specified egg collection.
     */
    public function show(EggCollection $eggCollection)
    {
        $eggCollection->load(['batch.farm', 'batch.house', 'recorder']);

        return view('poultry.egg-collections.show', compact('eggCollection'));
    }

    /**
     * Show the form for editing the specified egg collection.
     */
    public function edit(EggCollection $eggCollection)
    {
        $batches = PoultryBatch::where('batch_type', 'layer')->active()->get();
        return view('poultry.egg-collections.edit', compact('eggCollection', 'batches'));
    }

    /**
     * Update the specified egg collection.
     */
    public function update(Request $request, EggCollection $eggCollection)
    {
        $validated = $request->validate([
            'collection_date' => 'required|date',
            'collection_time' => 'nullable|date_format:H:i',
            'good_eggs' => 'required|integer|min:0',
            'broken_eggs' => 'nullable|integer|min:0',
            'dirty_eggs' => 'nullable|integer|min:0',
            'small_eggs' => 'nullable|integer|min:0',
            'double_yolk_eggs' => 'nullable|integer|min:0',
            'soft_shell_eggs' => 'nullable|integer|min:0',
            'average_weight_grams' => 'nullable|numeric|min:0',
            'temperature_celsius' => 'nullable|numeric',
            'humidity_percent' => 'nullable|numeric|min:0|max:100',
            'collected_by' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        // Check for duplicate record (excluding current)
        $exists = EggCollection::where('batch_id', $eggCollection->batch_id)
                              ->where('collection_date', $validated['collection_date'])
                              ->where('id', '!=', $eggCollection->id)
                              ->exists();
        
        if ($exists) {
            return back()->withInput()->with('error', 'Egg collection record already exists for this date.');
        }

        // Recalculate totals
        $validated['total_eggs'] = $validated['good_eggs'] + 
            ($validated['broken_eggs'] ?? 0) + 
            ($validated['dirty_eggs'] ?? 0);

        // Recalculate production rate
        $batch = $eggCollection->batch;
        if ($batch->current_quantity > 0) {
            $validated['production_rate'] = ($validated['total_eggs'] / $batch->current_quantity) * 100;
        }

        $eggCollection->update($validated);

        return redirect()->route('poultry.egg-collections.show', $eggCollection)
                        ->with('success', 'Egg collection record updated successfully.');
    }

    /**
     * Remove the specified egg collection.
     */
    public function destroy(EggCollection $eggCollection)
    {
        $eggCollection->delete();

        return redirect()->route('poultry.egg-collections.index')
                        ->with('success', 'Egg collection record deleted successfully.');
    }

    /**
     * Get egg collections by batch.
     */
    public function byBatch(PoultryBatch $batch, Request $request)
    {
        $query = $batch->eggCollections();

        // Filter by date range
        if ($request->has('start_date')) {
            $query->where('collection_date', '>=', $request->start_date);
        }
        if ($request->has('end_date')) {
            $query->where('collection_date', '<=', $request->end_date);
        }

        $collections = $query->latest('collection_date')->paginate(30);

        // Calculate summary statistics
        $stats = [
            'total_collections' => $collections->total(),
            'total_eggs' => $collections->sum('total_eggs'),
            'total_good_eggs' => $collections->sum('good_eggs'),
            'total_broken_eggs' => $collections->sum('broken_eggs'),
            'total_dirty_eggs' => $collections->sum('dirty_eggs'),
            'average_production_rate' => $collections->avg('production_rate'),
            'average_weight' => $collections->avg('average_weight_grams'),
        ];

        return view('poultry.egg-collections.by-batch', compact('batch', 'collections', 'stats'));
    }

    /**
     * Generate egg production report.
     */
    public function report(Request $request)
    {
        $startDate = $request->input('start_date', now()->subMonth());
        $endDate = $request->input('end_date', now());
        $batchId = $request->input('batch_id');

        $query = EggCollection::with(['batch'])
            ->whereBetween('collection_date', [$startDate, $endDate]);

        if ($batchId) {
            $query->where('batch_id', $batchId);
        }

        $collections = $query->get();

        $summary = [
            'total_collections' => $collections->count(),
            'total_eggs' => $collections->sum('total_eggs'),
            'total_good_eggs' => $collections->sum('good_eggs'),
            'total_broken_eggs' => $collections->sum('broken_eggs'),
            'total_dirty_eggs' => $collections->sum('dirty_eggs'),
            'total_small_eggs' => $collections->sum('small_eggs'),
            'average_production_rate' => $collections->avg('production_rate'),
            'average_weight' => $collections->avg('average_weight_grams'),
            'quality_percentage' => $collections->sum('total_eggs') > 0 
                ? ($collections->sum('good_eggs') / $collections->sum('total_eggs')) * 100 
                : 0,
        ];

        $batches = PoultryBatch::where('batch_type', 'layer')->get();

        return view('poultry.egg-collections.report', compact('collections', 'summary', 'batches', 'startDate', 'endDate'));
    }

    /**
     * Get daily egg production summary.
     */
    public function dailySummary(Request $request)
    {
        $date = $request->input('date', now()->toDateString());

        $collections = EggCollection::with(['batch.farm'])
            ->whereDate('collection_date', $date)
            ->get();

        $summary = [
            'date' => $date,
            'total_batches' => $collections->pluck('batch_id')->unique()->count(),
            'total_eggs' => $collections->sum('total_eggs'),
            'good_eggs' => $collections->sum('good_eggs'),
            'broken_eggs' => $collections->sum('broken_eggs'),
            'dirty_eggs' => $collections->sum('dirty_eggs'),
            'average_production_rate' => $collections->avg('production_rate'),
        ];

        return view('poultry.egg-collections.daily-summary', compact('collections', 'summary'));
    }
}
