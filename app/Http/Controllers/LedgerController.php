<?php

namespace App\Http\Controllers;

use App\Models\Ledger;
use App\Models\ChartOfAccount;
use App\Models\JournalEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LedgerController extends Controller
{
    public function index()
    {
        $ledgers = Ledger::with('account')->latest()->paginate(10);
        return view('ledgers.index', compact('ledgers'));
    }

    public function create()
    {
        $accounts = ChartOfAccount::where('is_active', true)->get();
        return view('ledgers.create', compact('accounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'chart_of_account_id' => 'required|exists:chart_of_accounts,id',
            'period_start' => 'required|date',
            'period_end' => 'required|date|after:period_start',
            'title' => 'required|string|max:255'
        ]);

        $ledger = new Ledger();
        $ledger->chart_of_account_id = $request->chart_of_account_id;
        $ledger->period_start = $request->period_start;
        $ledger->period_end = $request->period_end;
        $ledger->title = $request->title;
        $ledger->opening_balance = $this->calculateOpeningBalance($request->chart_of_account_id, $request->period_start);
        $ledger->closing_balance = $this->calculateClosingBalance($request->chart_of_account_id, $request->period_end);
        $ledger->data = $this->generateLedgerData($request->chart_of_account_id, $request->period_start, $request->period_end);
        $ledger->created_by = Auth::id();
        $ledger->save();

        return redirect()->route('ledgers.index')->with('success', 'Ledger created successfully.');
    }

    public function show(Ledger $ledger)
    {
        $ledger->load(['account', 'creator']);
        return view('ledgers.show', compact('ledger'));
    }

    public function edit(Ledger $ledger)
    {
        $accounts = ChartOfAccount::where('is_active', true)->get();
        return view('ledgers.edit', compact('ledger', 'accounts'));
    }

    public function update(Request $request, Ledger $ledger)
    {
        $request->validate([
            'chart_of_account_id' => 'required|exists:chart_of_accounts,id',
            'period_start' => 'required|date',
            'period_end' => 'required|date|after:period_start',
            'title' => 'required|string|max:255'
        ]);

        $ledger->update([
            'chart_of_account_id' => $request->chart_of_account_id,
            'period_start' => $request->period_start,
            'period_end' => $request->period_end,
            'title' => $request->title,
            'opening_balance' => $this->calculateOpeningBalance($request->chart_of_account_id, $request->period_start),
            'closing_balance' => $this->calculateClosingBalance($request->chart_of_account_id, $request->period_end),
            'data' => $this->generateLedgerData($request->chart_of_account_id, $request->period_start, $request->period_end),
            'updated_by' => Auth::id()
        ]);

        return redirect()->route('ledgers.show', $ledger)->with('success', 'Ledger updated successfully.');
    }

    public function destroy(Ledger $ledger)
    {
        $ledger->delete();
        return redirect()->route('ledgers.index')->with('success', 'Ledger deleted successfully.');
    }

    private function calculateOpeningBalance($accountId, $startDate)
    {
        // Calculate opening balance by summing all journal entries before the start date
        $debitTotal = JournalEntry::where('chart_of_account_id', $accountId)
            ->whereHas('journal', function ($query) use ($startDate) {
                $query->where('journal_date', '<', $startDate);
            })
            ->sum('debit_amount');

        $creditTotal = JournalEntry::where('chart_of_account_id', $accountId)
            ->whereHas('journal', function ($query) use ($startDate) {
                $query->where('journal_date', '<', $startDate);
            })
            ->sum('credit_amount');

        return $debitTotal - $creditTotal;
    }

    private function calculateClosingBalance($accountId, $endDate)
    {
        // Calculate closing balance by summing all journal entries up to the end date
        $debitTotal = JournalEntry::where('chart_of_account_id', $accountId)
            ->whereHas('journal', function ($query) use ($endDate) {
                $query->where('journal_date', '<=', $endDate);
            })
            ->sum('debit_amount');

        $creditTotal = JournalEntry::where('chart_of_account_id', $accountId)
            ->whereHas('journal', function ($query) use ($endDate) {
                $query->where('journal_date', '<=', $endDate);
            })
            ->sum('credit_amount');

        return $debitTotal - $creditTotal;
    }

    private function generateLedgerData($accountId, $startDate, $endDate)
    {
        // Get all journal entries for the account within the period
        $entries = JournalEntry::where('chart_of_account_id', $accountId)
            ->whereHas('journal', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('journal_date', [$startDate, $endDate]);
            })
            ->with(['journal'])
            ->get();

        $ledgerEntries = [];
        $runningBalance = $this->calculateOpeningBalance($accountId, $startDate);

        foreach ($entries as $entry) {
            $runningBalance += $entry->debit_amount - $entry->credit_amount;
            
            $ledgerEntries[] = [
                'date' => $entry->journal->journal_date,
                'description' => $entry->description ?: $entry->journal->description,
                'reference' => $entry->journal->reference_number,
                'debit' => $entry->debit_amount,
                'credit' => $entry->credit_amount,
                'balance' => $runningBalance
            ];
        }

        return $ledgerEntries;
    }
}
