<?php

namespace App\Http\Controllers;

use App\Models\FinancialStatement;
use App\Models\ChartOfAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FinancialStatementController extends Controller
{
    public function index()
    {
        $statements = FinancialStatement::latest()->paginate(10);
        return view('financial-statements.index', compact('statements'));
    }

    public function create()
    {
        return view('financial-statements.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:balance_sheet,income_statement,cash_flow_statement,trial_balance,general_ledger,accounts_receivable,accounts_payable,custom',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'name' => 'required|string|max:255'
        ]);

        $statement = new FinancialStatement();
        $statement->type = $request->type;
        $statement->start_date = $request->start_date;
        $statement->end_date = $request->end_date;
        $statement->name = $request->name;
        $statement->description = $request->description;
        $statement->data = $this->generateStatementData($request->type, $request->start_date, $request->end_date);
        $statement->status = 'generated';
        $statement->generated_at = now();
        $statement->created_by = Auth::id();
        $statement->save();

        return redirect()->route('financial-statements.index')->with('success', 'Financial statement created successfully.');
    }

    public function show(FinancialStatement $financialStatement)
    {
        // Rename for view consistency
        $statement = $financialStatement;
        return view('financial-statements.show', compact('statement'));
    }

    public function edit(FinancialStatement $financialStatement)
    {
        return view('financial-statements.edit', compact('financialStatement'));
    }

    public function update(Request $request, FinancialStatement $financialStatement)
    {
        $request->validate([
            'type' => 'required|in:balance_sheet,income_statement,cash_flow_statement,trial_balance,general_ledger,accounts_receivable,accounts_payable,custom',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'name' => 'required|string|max:255'
        ]);

        $financialStatement->update([
            'type' => $request->type,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'name' => $request->name,
            'description' => $request->description,
            'data' => $this->generateStatementData($request->type, $request->start_date, $request->end_date),
            'status' => 'generated',
            'generated_at' => now(),
            'updated_by' => Auth::id()
        ]);

        return redirect()->route('financial-statements.show', $financialStatement)->with('success', 'Financial statement updated successfully.');
    }

    public function destroy(FinancialStatement $financialStatement)
    {
        $financialStatement->delete();
        return redirect()->route('financial-statements.index')->with('success', 'Financial statement deleted successfully.');
    }

    private function generateStatementData($type, $startDate, $endDate)
    {
        // This is a simplified version - in production, you'd generate actual financial data
        switch ($type) {
            case 'balance_sheet':
                return $this->generateBalanceSheetData($startDate, $endDate);
            case 'income_statement':
                return $this->generateIncomeStatementData($startDate, $endDate);
            case 'cash_flow_statement':
                return $this->generateCashFlowData($startDate, $endDate);
            case 'trial_balance':
                return $this->generateTrialBalanceData($startDate, $endDate);
            case 'general_ledger':
                return $this->generateGeneralLedgerData($startDate, $endDate);
            case 'accounts_receivable':
                return $this->generateAccountsReceivableData($startDate, $endDate);
            case 'accounts_payable':
                return $this->generateAccountsPayableData($startDate, $endDate);
            default:
                return [];
        }
    }

    private function generateBalanceSheetData($startDate, $endDate)
    {
        // Generate balance sheet data from chart of accounts and journal entries
        return [
            'assets' => [
                'current_assets' => 0,
                'fixed_assets' => 0,
                'total_assets' => 0
            ],
            'liabilities' => [
                'current_liabilities' => 0,
                'long_term_liabilities' => 0,
                'total_liabilities' => 0
            ],
            'equity' => [
                'retained_earnings' => 0,
                'total_equity' => 0
            ]
        ];
    }

    private function generateIncomeStatementData($startDate, $endDate)
    {
        return [
            'revenue' => [
                'total_revenue' => 0
            ],
            'expenses' => [
                'total_expenses' => 0
            ],
            'net_income' => 0
        ];
    }

    private function generateCashFlowData($startDate, $endDate)
    {
        return [
            'operating_activities' => 0,
            'investing_activities' => 0,
            'financing_activities' => 0,
            'net_cash_flow' => 0
        ];
    }

    private function generateTrialBalanceData($startDate, $endDate)
    {
        return [
            'accounts' => [],
            'total_debits' => 0,
            'total_credits' => 0,
            'is_balanced' => true
        ];
    }

    private function generateGeneralLedgerData($startDate, $endDate)
    {
        return [
            'accounts' => [],
            'total_entries' => 0,
            'period_summary' => []
        ];
    }

    private function generateAccountsReceivableData($startDate, $endDate)
    {
        return [
            'customers' => [],
            'total_outstanding' => 0,
            'aging_summary' => [
                'current' => 0,
                '30_days' => 0,
                '60_days' => 0,
                '90_days_plus' => 0
            ]
        ];
    }

    private function generateAccountsPayableData($startDate, $endDate)
    {
        return [
            'suppliers' => [],
            'total_outstanding' => 0,
            'aging_summary' => [
                'current' => 0,
                '30_days' => 0,
                '60_days' => 0,
                '90_days_plus' => 0
            ]
        ];
    }
}
