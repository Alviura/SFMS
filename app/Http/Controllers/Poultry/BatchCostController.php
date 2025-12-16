<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\BatchCost;
use App\Models\PoultryBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BatchCostController extends Controller
{
    public function index(Request $request)
    {
        $query = BatchCost::with(['batch.farm']);

        if ($request->has('batch_id')) {
            $query->where('batch_id', $request->batch_id);
        }

        if ($request->has('cost_category')) {
            $query->where('cost_category', $request->cost_category);
        }

        $costs = $query->latest()->paginate(30);
        $batches = PoultryBatch::active()->get();

        return view('poultry.batch-costs.index', compact('costs', 'batches'));
    }

    public function create()
    {
        $batches = PoultryBatch::active()->get();
        return view('poultry.batch-costs.create', compact('batches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'batch_id' => 'required|exists:poultry_batches,id',
            'cost_date' => 'required|date',
            'cost_category' => 'required|in:feed,medication,vaccination,labor,utilities,equipment,maintenance,other',
            'description' => 'required|string|max:255',
            'quantity' => 'nullable|numeric|min:0',
            'unit_cost' => 'nullable|numeric|min:0',
            'total_cost' => 'required|numeric|min:0',
            'supplier' => 'nullable|string|max:255',
            'reference_number' => 'nullable|string|max:100',
            'payment_method' => 'nullable|in:cash,mpesa,bank_transfer,check,credit',
            'notes' => 'nullable|string',
        ]);

        $validated['recorded_by'] = Auth::id();
        $cost = BatchCost::create($validated);

        return redirect()->route('poultry.batch-costs.show', $cost)
                        ->with('success', 'Batch cost recorded successfully.');
    }

    public function show(BatchCost $batchCost)
    {
        $batchCost->load(['batch.farm', 'batch.house', 'recorder']);
        return view('poultry.batch-costs.show', compact('batchCost'));
    }

    public function edit(BatchCost $batchCost)
    {
        $batches = PoultryBatch::active()->get();
        return view('poultry.batch-costs.edit', compact('batchCost', 'batches'));
    }

    public function update(Request $request, BatchCost $batchCost)
    {
        $validated = $request->validate([
            'cost_date' => 'required|date',
            'cost_category' => 'required|in:feed,medication,vaccination,labor,utilities,equipment,maintenance,other',
            'description' => 'required|string|max:255',
            'quantity' => 'nullable|numeric|min:0',
            'unit_cost' => 'nullable|numeric|min:0',
            'total_cost' => 'required|numeric|min:0',
            'supplier' => 'nullable|string|max:255',
            'reference_number' => 'nullable|string|max:100',
            'payment_method' => 'nullable|in:cash,mpesa,bank_transfer,check,credit',
            'notes' => 'nullable|string',
        ]);

        $batchCost->update($validated);

        return redirect()->route('poultry.batch-costs.show', $batchCost)
                        ->with('success', 'Batch cost updated successfully.');
    }

    public function destroy(BatchCost $batchCost)
    {
        $batchCost->delete();
        return redirect()->route('poultry.batch-costs.index')
                        ->with('success', 'Batch cost deleted successfully.');
    }

    public function byBatch(PoultryBatch $batch)
    {
        $costs = $batch->costs()->latest()->paginate(30);

        $summary = [
            'total_costs' => $costs->sum('total_cost'),
            'by_category' => $batch->costs()
                ->selectRaw('cost_category, SUM(total_cost) as total')
                ->groupBy('cost_category')
                ->get(),
            'cost_per_bird' => $batch->current_quantity > 0 
                ? $batch->costs()->sum('total_cost') / $batch->current_quantity 
                : 0,
        ];

        return view('poultry.batch-costs.by-batch', compact('batch', 'costs', 'summary'));
    }

    public function report(Request $request)
    {
        $startDate = $request->input('start_date', now()->subMonth());
        $endDate = $request->input('end_date', now());
        $batchId = $request->input('batch_id');

        $query = BatchCost::with(['batch'])
            ->whereBetween('cost_date', [$startDate, $endDate]);

        if ($batchId) {
            $query->where('batch_id', $batchId);
        }

        $costs = $query->get();

        $summary = [
            'total_costs' => $costs->sum('total_cost'),
            'by_category' => $costs->groupBy('cost_category')->map(function($items) {
                return $items->sum('total_cost');
            })->sortDesc(),
            'average_daily_cost' => $costs->count() > 0 
                ? $costs->sum('total_cost') / $costs->pluck('cost_date')->unique()->count() 
                : 0,
        ];

        $batches = PoultryBatch::all();

        return view('poultry.batch-costs.report', compact('costs', 'summary', 'batches', 'startDate', 'endDate'));
    }
}
