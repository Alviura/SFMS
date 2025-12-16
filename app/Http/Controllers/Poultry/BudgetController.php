<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\Budget;
use App\Models\BudgetItem;
use App\Models\PoultryFarm;
use App\Models\BatchCost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class BudgetController extends Controller
{
    /**
     * Display a listing of budgets
     */
    public function index()
    {
        $budgets = Budget::where('department', 'poultry')
            ->with(['budgetItems', 'creator'])
            ->latest()
            ->paginate(15);

        return view('poultry.budgets.index', compact('budgets'));
    }

    /**
     * Export budget to Excel/CSV
     */
    public function export(Budget $budget, Request $request)
    {
        $format = $request->input('format', 'excel');
        $exportService = app(\App\Services\ReportExportService::class);
        
        // Load budget items with actuals
        $budget->load('budgetItems');
        
        // Create export
        $export = new \App\Exports\Poultry\BudgetExport($budget->budgetItems, $budget->name);
        $filename = $exportService->generateFilename('budget_' . $budget->id);
        
        if ($format === 'csv') {
            return $exportService->exportToCsv($export, $filename);
        }
        
        return $exportService->exportToExcel($export, $filename);
    }

    /**
     * Store a newly created budget
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'period' => 'required|in:monthly,quarterly,annual,custom',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'description' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.category' => 'required|string',
            'items.*.amount' => 'required|numeric|min:0',
            'items.*.notes' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // Create budget
            $budget = Budget::create([
                'name' => $validated['name'],
                'department' => 'poultry',
                'period' => $validated['period'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'description' => $validated['description'] ?? null,
                'status' => 'draft',
                'total_expense' => collect($validated['items'])->sum('amount'),
                'total_income' => 0,
                'net_amount' => -collect($validated['items'])->sum('amount'),
                'created_by' => Auth::id(),
            ]);

            // Create budget items
            foreach ($validated['items'] as $item) {
                BudgetItem::create([
                    'budget_id' => $budget->id,
                    'type' => 'expense',
                    'name' => $item['category'],
                    'amount' => $item['amount'],
                    'actual_amount' => 0,
                    'variance' => 0,
                    'variance_percentage' => 0,
                    'notes' => $item['notes'] ?? null,
                    'created_by' => Auth::id(),
                ]);
            }

            DB::commit();

            return redirect()->route('poultry.budgets.show', $budget->id)
                ->with('success', 'Budget created successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Failed to create budget: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified budget
     */
    public function show(Budget $budget)
    {
        $budget->load(['budgetItems', 'creator']);
        
        return view('poultry.budgets.show', compact('budget'));
    }

    /**
     * Show the form for editing the specified budget
     */
    public function edit(Budget $budget)
    {
        if ($budget->status === 'active') {
            return back()->with('error', 'Cannot edit an active budget. Please create a new version instead.');
        }

        $farms = PoultryFarm::active()->get();
        $costCategories = $this->getCostCategories();
        $budget->load('budgetItems');
        
        return view('poultry.budgets.edit', compact('budget', 'farms', 'costCategories'));
    }

    /**
     * Update the specified budget
     */
    public function update(Request $request, Budget $budget)
    {
        if ($budget->status === 'active') {
            return back()->with('error', 'Cannot edit an active budget.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'period' => 'required|in:monthly,quarterly,annual,custom',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'description' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.id' => 'nullable|exists:budget_items,id',
            'items.*.category' => 'required|string',
            'items.*.amount' => 'required|numeric|min:0',
            'items.*.notes' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // Update budget
            $budget->update([
                'name' => $validated['name'],
                'period' => $validated['period'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'description' => $validated['description'] ?? null,
                'total_expense' => collect($validated['items'])->sum('amount'),
                'net_amount' => -collect($validated['items'])->sum('amount'),
                'updated_by' => Auth::id(),
            ]);

            // Get existing item IDs
            $existingIds = collect($validated['items'])
                ->pluck('id')
                ->filter()
                ->toArray();

            // Delete removed items
            $budget->budgetItems()
                ->whereNotIn('id', $existingIds)
                ->delete();

            // Update or create items
            foreach ($validated['items'] as $item) {
                if (isset($item['id'])) {
                    // Update existing item
                    BudgetItem::where('id', $item['id'])->update([
                        'name' => $item['category'],
                        'amount' => $item['amount'],
                        'notes' => $item['notes'] ?? null,
                        'updated_by' => Auth::id(),
                    ]);
                } else {
                    // Create new item
                    BudgetItem::create([
                        'budget_id' => $budget->id,
                        'type' => 'expense',
                        'name' => $item['category'],
                        'amount' => $item['amount'],
                        'actual_amount' => 0,
                        'variance' => 0,
                        'variance_percentage' => 0,
                        'notes' => $item['notes'] ?? null,
                        'created_by' => Auth::id(),
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('poultry.budgets.show', $budget->id)
                ->with('success', 'Budget updated successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Failed to update budget: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified budget
     */
    public function destroy(Budget $budget)
    {
        if ($budget->status === 'active') {
            return back()->with('error', 'Cannot delete an active budget.');
        }

        $budget->delete();

        return redirect()->route('poultry.budgets.index')
            ->with('success', 'Budget deleted successfully');
    }

    /**
     * Show budget vs actual comparison
     */
    public function vsActual(Budget $budget)
    {
        $budget->load('budgetItems');
        
        // Update actuals before displaying
        $this->updateActuals($budget);
        
        $budget->refresh();
        
        return view('poultry.budgets.vs-actual', compact('budget'));
    }

    /**
     * Update actual amounts from batch costs
     */
    public function updateActuals(Budget $budget)
    {
        DB::beginTransaction();
        try {
            // Get all batch costs within the budget period
            $costs = BatchCost::whereBetween('cost_date', [
                $budget->start_date,
                $budget->end_date
            ])->get();

            // Group costs by category
            $costsByCategory = [
                'feed' => $costs->where('cost_type', 'feed')->sum('amount'),
                'medication' => $costs->where('cost_type', 'medication')->sum('amount'),
                'labor' => $costs->where('cost_type', 'labor')->sum('amount'),
                'utilities' => $costs->where('cost_type', 'utilities')->sum('amount'),
                'overhead' => $costs->where('cost_type', 'overhead')->sum('amount'),
                'chicks' => $costs->where('cost_type', 'chicks')->sum('amount'),
                'mortality' => $costs->where('cost_type', 'mortality')->sum('amount'),
                'other' => $costs->where('cost_type', 'other')->sum('amount'),
            ];

            // Update each budget item
            foreach ($budget->budgetItems as $item) {
                $category = strtolower($item->name);
                $actualAmount = $costsByCategory[$category] ?? 0;
                
                $variance = $actualAmount - $item->amount;
                $variancePercentage = $item->amount > 0 
                    ? ($variance / $item->amount) * 100 
                    : 0;

                $item->update([
                    'actual_amount' => $actualAmount,
                    'variance' => $variance,
                    'variance_percentage' => $variancePercentage,
                    'updated_by' => Auth::id(),
                ]);
            }

            // Update budget totals
            $budget->update([
                'total_expense' => $budget->budgetItems->sum('amount'),
                'updated_by' => Auth::id(),
            ]);

            DB::commit();

            return back()->with('success', 'Actuals updated successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to update actuals: ' . $e->getMessage());
        }
    }

    /**
     * Approve a budget
     */
    public function approve(Budget $budget)
    {
        if ($budget->status !== 'draft') {
            return back()->with('error', 'Only draft budgets can be approved.');
        }

        $budget->update([
            'status' => 'active',
            'updated_by' => Auth::id(),
        ]);

        return back()->with('success', 'Budget approved and activated');
    }

    /**
     * Get cost categories for poultry
     */
    protected function getCostCategories()
    {
        return [
            'chicks' => 'Chick Cost',
            'feed' => 'Feed Cost',
            'medication' => 'Medication Cost',
            'labor' => 'Labor Cost',
            'utilities' => 'Utilities Cost',
            'overhead' => 'Overhead Cost',
            'mortality' => 'Mortality Cost',
            'other' => 'Other Costs',
        ];
    }
}
