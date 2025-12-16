<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\HarvestRecord;
use App\Models\PoultryBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HarvestController extends Controller
{
    public function index(Request $request)
    {
        $query = HarvestRecord::with(['batch.farm']);

        if ($request->has('batch_id')) {
            $query->where('batch_id', $request->batch_id);
        }

        if ($request->has('start_date')) {
            $query->where('harvest_date', '>=', $request->start_date);
        }

        if ($request->has('end_date')) {
            $query->where('harvest_date', '<=', $request->end_date);
        }

        $harvests = $query->latest('harvest_date')->paginate(30);
        $batches = PoultryBatch::whereIn('status', ['completed', 'harvested'])->get();

        return view('poultry.harvest-records.index', compact('harvests', 'batches'));
    }

    public function create()
    {
        $batches = PoultryBatch::where('status', 'completed')->get();
        return view('poultry.harvest-records.create', compact('batches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'batch_id' => 'required|exists:poultry_batches,id',
            'harvest_date' => 'required|date',
            'birds_harvested' => 'required|integer|min:1',
            'total_live_weight_kg' => 'required|numeric|min:0',
            'average_weight_kg' => 'required|numeric|min:0',
            'total_carcass_weight_kg' => 'nullable|numeric|min:0',
            'dressing_percentage' => 'nullable|numeric|min:0|max:100',
            'grade_a_count' => 'nullable|integer|min:0',
            'grade_b_count' => 'nullable|integer|min:0',
            'grade_c_count' => 'nullable|integer|min:0',
            'rejected_count' => 'nullable|integer|min:0',
            'unit_price_per_kg' => 'nullable|numeric|min:0',
            'total_revenue' => 'nullable|numeric|min:0',
            'buyer_name' => 'nullable|string|max:255',
            'buyer_contact' => 'nullable|string|max:100',
            'transportation_cost' => 'nullable|numeric|min:0',
            'other_costs' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $validated['recorded_by'] = Auth::id();
            $harvest = HarvestRecord::create($validated);

            // Update batch status
            $batch = PoultryBatch::find($validated['batch_id']);
            $batch->status = 'harvested';
            $batch->save();

            DB::commit();

            return redirect()->route('poultry.harvests.show', $harvest)
                            ->with('success', 'Harvest record created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to create harvest record: ' . $e->getMessage());
        }
    }

    public function show(HarvestRecord $harvest)
    {
        $harvest->load(['batch.farm', 'batch.house', 'recorder']);

        $metrics = [
            'avg_weight' => $harvest->average_weight_kg,
            'dressing_percentage' => $harvest->dressing_percentage,
            'total_revenue' => $harvest->total_revenue,
            'total_costs' => ($harvest->transportation_cost ?? 0) + ($harvest->other_costs ?? 0),
            'net_profit' => $harvest->total_revenue - (($harvest->transportation_cost ?? 0) + ($harvest->other_costs ?? 0)),
        ];

        return view('poultry.harvest-records.show', compact('harvest', 'metrics'));
    }

    public function edit(HarvestRecord $harvest)
    {
        $batches = PoultryBatch::whereIn('status', ['completed', 'harvested'])->get();
        return view('poultry.harvest-records.edit', compact('harvest', 'batches'));
    }

    public function update(Request $request, HarvestRecord $harvest)
    {
        $validated = $request->validate([
            'harvest_date' => 'required|date',
            'birds_harvested' => 'required|integer|min:1',
            'total_live_weight_kg' => 'required|numeric|min:0',
            'average_weight_kg' => 'required|numeric|min:0',
            'total_carcass_weight_kg' => 'nullable|numeric|min:0',
            'dressing_percentage' => 'nullable|numeric|min:0|max:100',
            'grade_a_count' => 'nullable|integer|min:0',
            'grade_b_count' => 'nullable|integer|min:0',
            'grade_c_count' => 'nullable|integer|min:0',
            'rejected_count' => 'nullable|integer|min:0',
            'unit_price_per_kg' => 'nullable|numeric|min:0',
            'total_revenue' => 'nullable|numeric|min:0',
            'buyer_name' => 'nullable|string|max:255',
            'buyer_contact' => 'nullable|string|max:100',
            'transportation_cost' => 'nullable|numeric|min:0',
            'other_costs' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $harvest->update($validated);

        return redirect()->route('poultry.harvests.show', $harvest)
                        ->with('success', 'Harvest record updated successfully.');
    }

    public function destroy(HarvestRecord $harvest)
    {
        DB::beginTransaction();
        try {
            // Revert batch status
            $batch = $harvest->batch;
            $batch->status = 'completed';
            $batch->save();

            $harvest->delete();

            DB::commit();

            return redirect()->route('poultry.harvests.index')
                            ->with('success', 'Harvest record deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to delete harvest record: ' . $e->getMessage());
        }
    }

    public function report(Request $request)
    {
        $startDate = $request->input('start_date', now()->subMonth());
        $endDate = $request->input('end_date', now());

        $harvests = HarvestRecord::with(['batch'])
            ->whereBetween('harvest_date', [$startDate, $endDate])
            ->get();

        $summary = [
            'total_harvests' => $harvests->count(),
            'total_birds' => $harvests->sum('birds_harvested'),
            'total_weight' => $harvests->sum('total_live_weight_kg'),
            'average_weight' => $harvests->avg('average_weight_kg'),
            'total_revenue' => $harvests->sum('total_revenue'),
            'total_costs' => $harvests->sum('transportation_cost') + $harvests->sum('other_costs'),
            'average_dressing_percentage' => $harvests->avg('dressing_percentage'),
        ];

        return view('poultry.harvest-records.report', compact('harvests', 'summary', 'startDate', 'endDate'));
    }
}
