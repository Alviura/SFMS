<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\BudgetItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BudgetController extends Controller
{
    public function index()
    {
        $budgets = Budget::with('items')->latest()->paginate(10);
        return view('budgets.index', compact('budgets'));
    }

    public function create()
    {
        return view('budgets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'budget_year' => 'required|integer|min:2020|max:2050', 
            'budget_type' => 'required|in:operational,capital,project,departmental',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'description' => 'nullable|string',
            'action' => 'required|in:draft,active',
            'categories' => 'nullable|array',
            'categories.*.name' => 'required_with:categories|string|max:255',
            'categories.*.type' => 'required_with:categories|in:expense,revenue',
            'categories.*.amount' => 'required_with:categories|numeric|min:0',
            'categories.*.priority' => 'nullable|in:high,medium,low',
            'categories.*.notes' => 'nullable|string'
        ]);

        DB::transaction(function () use ($request) {
            $categories = $request->categories ?? [];
            
            // Calculate totals by type
            $totalIncome = collect($categories)->where('type', 'revenue')->sum('amount');
            $totalExpense = collect($categories)->where('type', 'expense')->sum('amount');
            $netAmount = $totalIncome - $totalExpense;

            // Map action to status
            $status = $request->action === 'active' ? 'active' : 'draft';

            $budget = Budget::create([
                'name' => $request->name,
                'year' => $request->budget_year,
                'period' => $request->budget_type,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'total_income' => $totalIncome,
                'total_expense' => $totalExpense,
                'net_amount' => $netAmount,
                'description' => $request->description,
                'status' => $status,
                'created_by' => Auth::id()
            ]);

            foreach ($categories as $category) {
                BudgetItem::create([
                    'budget_id' => $budget->id,
                    'name' => $category['name'],
                    'type' => $category['type'], // expense or revenue
                    'amount' => $category['amount'],
                    'actual_amount' => 0,
                    'variance' => $category['amount'],
                    'priority' => $category['priority'] ?? 'medium',
                    'notes' => $category['notes'] ?? '',
                    'created_by' => Auth::id()
                ]);
            }
        });

        return redirect()->route('budgets.index')->with('success', 'Budget created successfully.');
    }

    public function show(Budget $budget)
    {
        $budget->load(['items', 'creator']);
        return view('budgets.show', compact('budget'));
    }

    public function edit(Budget $budget)
    {
        $budget->load('items');
        return view('budgets.edit', compact('budget'));
    }

    public function update(Request $request, Budget $budget)
    {
        $request->validate([
            'budget_name' => 'required|string|max:255',
            'budget_year' => 'required|integer|min:2020|max:2050',
            'budget_period' => 'required|in:monthly,quarterly,yearly',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'description' => 'nullable|string',
            'status' => 'required|in:draft,active,closed',
            'items' => 'required|array|min:1',
            'items.*.category' => 'required|string|max:255',
            'items.*.description' => 'required|string',
            'items.*.budgeted_amount' => 'required|numeric|min:0'
        ]);

        DB::transaction(function () use ($request, $budget) {
            $totalBudget = collect($request->items)->sum('budgeted_amount');

            $budget->update([
                'budget_name' => $request->budget_name,
                'budget_year' => $request->budget_year,
                'budget_period' => $request->budget_period,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'total_budget' => $totalBudget,
                'description' => $request->description,
                'status' => $request->status,
                'updated_by' => Auth::id()
            ]);

            // Delete existing items and create new ones
            $budget->items()->delete();

            foreach ($request->items as $item) {
                BudgetItem::create([
                    'budget_id' => $budget->id,
                    'category' => $item['category'],
                    'description' => $item['description'],
                    'budgeted_amount' => $item['budgeted_amount'],
                    'actual_amount' => 0,
                    'variance' => $item['budgeted_amount'],
                    'created_by' => Auth::id()
                ]);
            }
        });

        return redirect()->route('budgets.show', $budget)->with('success', 'Budget updated successfully.');
    }

    public function destroy(Budget $budget)
    {
        $budget->delete();
        return redirect()->route('budgets.index')->with('success', 'Budget deleted successfully.');
    }
}
