<?php

namespace App\Http\Controllers;

use App\Models\ChartOfAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChartOfAccountController extends Controller
{
    public function index()
    {
        $accounts = ChartOfAccount::latest()->paginate(10);
        return view('chart-of-accounts.index', compact('accounts'));
    }

    public function create()
    {
        return view('chart-of-accounts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'account_code' => 'required|string|unique:chart_of_accounts,account_code|max:20',
            'name' => 'required|string|max:255',
            'type' => 'required|in:asset,liability,equity,income,expense',
            'parent_id' => 'nullable|exists:chart_of_accounts,id',
            'description' => 'nullable|string',
            'opening_balance' => 'nullable|numeric|min:0',
            'is_active' => 'boolean'
        ]);

        ChartOfAccount::create($request->all() + ['created_by' => Auth::id()]);

        return redirect()->route('chart-of-accounts.index')->with('success', 'Chart of account created successfully.');
    }

    public function show(ChartOfAccount $chartOfAccount)
    {
        $chartOfAccount->load(['parent', 'children', 'journalEntries']);
        $account = $chartOfAccount; // Pass as $account to match the view expectation
        return view('chart-of-accounts.show', compact('account'));
    }

    public function edit(ChartOfAccount $chartOfAccount)
    {
        $parentAccounts = ChartOfAccount::where('id', '!=', $chartOfAccount->id)->get();
        $account = $chartOfAccount; // Pass as $account to match the view expectation
        return view('chart-of-accounts.edit', compact('account', 'chartOfAccount', 'parentAccounts'));
    }

    public function update(Request $request, ChartOfAccount $chartOfAccount)
    {
        $request->validate([
            'account_code' => 'required|string|max:20|unique:chart_of_accounts,account_code,' . $chartOfAccount->id,
            'name' => 'required|string|max:255',
            'type' => 'required|in:asset,liability,equity,income,expense',
            'parent_id' => 'nullable|exists:chart_of_accounts,id',
            'description' => 'nullable|string',
            'opening_balance' => 'nullable|numeric|min:0',
            'is_active' => 'boolean'
        ]);

        $chartOfAccount->update($request->all() + ['updated_by' => Auth::id()]);

        return redirect()->route('chart-of-accounts.show', $chartOfAccount)->with('success', 'Chart of account updated successfully.');
    }

    public function destroy(ChartOfAccount $chartOfAccount)
    {
        $chartOfAccount->delete();
        return redirect()->route('chart-of-accounts.index')->with('success', 'Chart of account deleted successfully.');
    }
}
