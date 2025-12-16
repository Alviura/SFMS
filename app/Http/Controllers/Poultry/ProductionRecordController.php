<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\DailyProductionRecord;
use App\Models\PoultryBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductionRecordController extends Controller
{
    /**
     * Display a listing of production records.
     */
    public function index(Request $request)
    {
        $query = DailyProductionRecord::with(['batch.farm']);

        // Filter by batch
        if ($request->has('batch_id')) {
            $query->where('batch_id', $request->batch_id);
        }

        // Filter by date range
        if ($request->has('start_date')) {
            $query->where('record_date', '>=', $request->start_date);
        }
        if ($request->has('end_date')) {
            $query->where('record_date', '<=', $request->end_date);
        }

        $records = $query->latest('record_date')->paginate(30);
        $batches = PoultryBatch::active()->get();

        return view('poultry.production-records.index', compact('records', 'batches'));
    }

    /**
     * Show the form for creating a new production record.
     */
    public function create()
    {
        $batches = PoultryBatch::active()->get();
        return view('poultry.production-records.create', compact('batches'));
    }

    /**
     * Store a newly created production record.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'batch_id' => 'required|exists:poultry_batches,id',
            'record_date' => 'required|date',
            'bird_count' => 'required|integer|min:0',
            'mortality_count' => 'required|integer|min:0',
            'culled_count' => 'nullable|integer|min:0',
            'feed_consumed_kg' => 'required|numeric|min:0',
            'water_consumed_liters' => 'nullable|numeric|min:0',
            'eggs_collected' => 'nullable|integer|min:0',
            'average_weight_grams' => 'nullable|numeric|min:0',
            'temperature_celsius' => 'nullable|numeric',
            'humidity_percent' => 'nullable|numeric|min:0|max:100',
            'medication_given' => 'nullable|string',
            'medication_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        // Check for duplicate record
        $exists = DailyProductionRecord::where('batch_id', $validated['batch_id'])
                                      ->where('record_date', $validated['record_date'])
                                      ->exists();
        
        if ($exists) {
            return back()->withInput()->with('error', 'Production record already exists for this date.');
        }

        DB::beginTransaction();
        try {
            // Get batch details
            $batch = PoultryBatch::find($validated['batch_id']);
            
            // Calculate age in days
            $validated['age_in_days'] = now()->parse($validated['record_date'])
                ->diffInDays($batch->placement_date);

            // Calculate FCR if applicable
            if ($validated['average_weight_grams'] > 0) {
                $validated['fcr'] = $validated['feed_consumed_kg'] /
                    ($validated['average_weight_grams'] / 1000 * $validated['bird_count']);
            }

            // Calculate mortality rate
            if ($batch->initial_quantity > 0) {
                $validated['mortality_rate'] = ($batch->total_mortality / $batch->initial_quantity) * 100;
            }

            $validated['recorded_by'] = Auth::id();

            $record = DailyProductionRecord::create($validated);

            // Update batch mortality if any
            if ($validated['mortality_count'] > 0) {
                $batch->total_mortality += $validated['mortality_count'];
                $batch->updateCurrentQuantity();
                $batch->calculateMortalityRate();
            }

            DB::commit();

            return redirect()->route('poultry.production-records.show', $record)
                            ->with('success', 'Production record created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to create production record: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified production record.
     */
    public function show(DailyProductionRecord $productionRecord)
    {
        $productionRecord->load(['batch.farm', 'batch.house', 'recorder']);

        return view('poultry.production-records.show', compact('productionRecord'));
    }

    /**
     * Show the form for editing the specified production record.
     */
    public function edit(DailyProductionRecord $productionRecord)
    {
        $batches = PoultryBatch::active()->get();
        return view('poultry.production-records.edit', compact('productionRecord', 'batches'));
    }

    /**
     * Update the specified production record.
     */
    public function update(Request $request, DailyProductionRecord $productionRecord)
    {
        $validated = $request->validate([
            'record_date' => 'required|date',
            'bird_count' => 'required|integer|min:0',
            'mortality_count' => 'required|integer|min:0',
            'culled_count' => 'nullable|integer|min:0',
            'feed_consumed_kg' => 'required|numeric|min:0',
            'water_consumed_liters' => 'nullable|numeric|min:0',
            'eggs_collected' => 'nullable|integer|min:0',
            'average_weight_grams' => 'nullable|numeric|min:0',
            'temperature_celsius' => 'nullable|numeric',
            'humidity_percent' => 'nullable|numeric|min:0|max:100',
            'medication_given' => 'nullable|string',
            'medication_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        // Check for duplicate record (excluding current)
        $exists = DailyProductionRecord::where('batch_id', $productionRecord->batch_id)
                                      ->where('record_date', $validated['record_date'])
                                      ->where('id', '!=', $productionRecord->id)
                                      ->exists();

        if ($exists) {
            return back()->withInput()->with('error', 'Production record already exists for this date.');
        }

        // Recalculate FCR if applicable
        if ($validated['average_weight_grams'] > 0 && $validated['bird_count'] > 0) {
            $validated['fcr'] = $validated['feed_consumed_kg'] /
                ($validated['average_weight_grams'] / 1000 * $validated['bird_count']);
        }

        $productionRecord->update($validated);

        return redirect()->route('poultry.production-records.show', $productionRecord)
                        ->with('success', 'Production record updated successfully.');
    }

    /**
     * Remove the specified production record.
     */
    public function destroy(DailyProductionRecord $productionRecord)
    {
        $productionRecord->delete();

        return redirect()->route('poultry.production-records.index')
                        ->with('success', 'Production record deleted successfully.');
    }

    /**
     * Get production records by batch.
     */
    public function byBatch(PoultryBatch $batch, Request $request)
    {
        $query = $batch->dailyRecords();

        // Filter by date range
        if ($request->has('start_date')) {
            $query->where('record_date', '>=', $request->start_date);
        }
        if ($request->has('end_date')) {
            $query->where('record_date', '<=', $request->end_date);
        }

        $records = $query->latest('record_date')->paginate(30);

        // Calculate summary statistics
        $stats = [
            'total_records' => $records->total(),
            'total_mortality' => $records->sum('mortality_count'),
            'total_feed_consumed' => $records->sum('feed_consumed_kg'),
            'average_fcr' => $records->avg('fcr'),
            'average_weight' => $records->avg('average_weight_grams'),
            'total_eggs' => $records->sum('eggs_collected'),
        ];

        return view('poultry.production-records.by-batch', compact('batch', 'records', 'stats'));
    }

    /**
     * Generate production report.
     */
    public function report(Request $request)
    {
        $startDate = $request->input('start_date', now()->subMonth());
        $endDate = $request->input('end_date', now());
        $batchId = $request->input('batch_id');

        $query = DailyProductionRecord::with(['batch'])
            ->whereBetween('record_date', [$startDate, $endDate]);

        if ($batchId) {
            $query->where('batch_id', $batchId);
        }

        $records = $query->get();

        $summary = [
            'total_records' => $records->count(),
            'total_mortality' => $records->sum('mortality_count'),
            'total_feed_consumed' => $records->sum('feed_consumed_kg'),
            'average_fcr' => $records->avg('fcr'),
            'total_eggs_collected' => $records->sum('eggs_collected'),
            'average_temperature' => $records->avg('temperature_celsius'),
            'average_humidity' => $records->avg('humidity_percent'),
            'total_medication_cost' => $records->sum('medication_cost'),
        ];

        $batches = PoultryBatch::all();

        return view('poultry.production-records.report', compact('records', 'summary', 'batches', 'startDate', 'endDate'));
    }
}
