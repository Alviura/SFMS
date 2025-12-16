<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\PoultryHealthRecord;
use App\Models\PoultryBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HealthRecordController extends Controller
{
    public function index(Request $request)
    {
        $query = PoultryHealthRecord::with(['batch.farm']);

        if ($request->has('batch_id')) {
            $query->where('batch_id', $request->batch_id);
        }

        if ($request->has('record_type')) {
            $query->where('record_type', $request->record_type);
        }

        if ($request->has('start_date')) {
            $query->where('record_date', '>=', $request->start_date);
        }

        if ($request->has('end_date')) {
            $query->where('record_date', '<=', $request->end_date);
        }

        $records = $query->latest('record_date')->paginate(30);
        $batches = PoultryBatch::active()->get();

        return view('poultry.health-records.index', compact('records', 'batches'));
    }

    public function create()
    {
        $batches = PoultryBatch::active()->get();
        return view('poultry.health-records.create', compact('batches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'batch_id' => 'required|exists:poultry_batches,id',
            'record_date' => 'required|date',
            'record_type' => 'required|in:vaccination,treatment,diagnosis,checkup,mortality_investigation',
            'disease_condition' => 'nullable|string|max:255',
            'symptoms' => 'nullable|string',
            'diagnosis' => 'nullable|string',
            'treatment_given' => 'nullable|string',
            'medication_name' => 'nullable|string|max:255',
            'dosage' => 'nullable|string|max:100',
            'administration_route' => 'nullable|in:oral,injection,spray,water,feed',
            'treatment_duration_days' => 'nullable|integer|min:1',
            'birds_affected' => 'nullable|integer|min:0',
            'birds_treated' => 'nullable|integer|min:0',
            'mortality_count' => 'nullable|integer|min:0',
            'cost' => 'nullable|numeric|min:0',
            'veterinarian_name' => 'nullable|string|max:255',
            'next_followup_date' => 'nullable|date|after:record_date',
            'outcome' => 'nullable|in:recovered,recovering,died,ongoing',
            'notes' => 'nullable|string',
        ]);

        $validated['recorded_by'] = Auth::id();

        $record = PoultryHealthRecord::create($validated);

        return redirect()->route('poultry.health-records.show', $record)
                        ->with('success', 'Health record created successfully.');
    }

    public function show(PoultryHealthRecord $healthRecord)
    {
        $healthRecord->load(['batch.farm', 'batch.house', 'recorder']);

        return view('poultry.health-records.show', compact('healthRecord'));
    }

    public function edit(PoultryHealthRecord $healthRecord)
    {
        $batches = PoultryBatch::active()->get();
        return view('poultry.health-records.edit', compact('healthRecord', 'batches'));
    }

    public function update(Request $request, PoultryHealthRecord $healthRecord)
    {
        $validated = $request->validate([
            'record_date' => 'required|date',
            'record_type' => 'required|in:vaccination,treatment,diagnosis,checkup,mortality_investigation',
            'disease_condition' => 'nullable|string|max:255',
            'symptoms' => 'nullable|string',
            'diagnosis' => 'nullable|string',
            'treatment_given' => 'nullable|string',
            'medication_name' => 'nullable|string|max:255',
            'dosage' => 'nullable|string|max:100',
            'administration_route' => 'nullable|in:oral,injection,spray,water,feed',
            'treatment_duration_days' => 'nullable|integer|min:1',
            'birds_affected' => 'nullable|integer|min:0',
            'birds_treated' => 'nullable|integer|min:0',
            'mortality_count' => 'nullable|integer|min:0',
            'cost' => 'nullable|numeric|min:0',
            'veterinarian_name' => 'nullable|string|max:255',
            'next_followup_date' => 'nullable|date|after:record_date',
            'outcome' => 'nullable|in:recovered,recovering,died,ongoing',
            'notes' => 'nullable|string',
        ]);

        $healthRecord->update($validated);

        return redirect()->route('poultry.health-records.show', $healthRecord)
                        ->with('success', 'Health record updated successfully.');
    }

    public function destroy(PoultryHealthRecord $healthRecord)
    {
        $healthRecord->delete();

        return redirect()->route('poultry.health-records.index')
                        ->with('success', 'Health record deleted successfully.');
    }

    public function byBatch(PoultryBatch $batch, Request $request)
    {
        $query = $batch->healthRecords();

        if ($request->has('record_type')) {
            $query->where('record_type', $request->record_type);
        }

        $records = $query->latest('record_date')->paginate(30);

        $stats = [
            'total_records' => $records->total(),
            'total_birds_affected' => $records->sum('birds_affected'),
            'total_mortality' => $records->sum('mortality_count'),
            'total_cost' => $records->sum('cost'),
        ];

        return view('poultry.health-records.by-batch', compact('batch', 'records', 'stats'));
    }

    public function report(Request $request)
    {
        $startDate = $request->input('start_date', now()->subMonth());
        $endDate = $request->input('end_date', now());
        $batchId = $request->input('batch_id');

        $query = PoultryHealthRecord::with(['batch'])
            ->whereBetween('record_date', [$startDate, $endDate]);

        if ($batchId) {
            $query->where('batch_id', $batchId);
        }

        $records = $query->get();

        $summary = [
            'total_records' => $records->count(),
            'by_type' => $records->groupBy('record_type')->map->count(),
            'total_birds_affected' => $records->sum('birds_affected'),
            'total_mortality' => $records->sum('mortality_count'),
            'total_cost' => $records->sum('cost'),
            'common_diseases' => $records->where('disease_condition', '!=', null)
                ->groupBy('disease_condition')
                ->map->count()
                ->sortDesc()
                ->take(10),
        ];

        $batches = PoultryBatch::all();

        return view('poultry.health-records.report', compact('records', 'summary', 'batches', 'startDate', 'endDate'));
    }
}
