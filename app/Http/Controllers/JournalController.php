<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use App\Models\JournalEntry;
use App\Models\ChartOfAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class JournalController extends Controller
{
    public function index()
    {
        $journals = Journal::with('entries')->latest()->paginate(10);
        return view('journals.index', compact('journals'));
    }

    public function create()
    {
        $accounts = ChartOfAccount::where('is_active', true)->get();
        return view('journals.create', compact('accounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'reference_number' => 'nullable|string|max:255',
            'description' => 'required|string',
            'status' => 'nullable|string|in:draft,posted',
            'entries' => 'required|array|min:2',
            'entries.*.account_id' => 'required|exists:chart_of_accounts,id',
            'entries.*.debit_amount' => 'nullable|numeric|min:0',
            'entries.*.credit_amount' => 'nullable|numeric|min:0',
            'entries.*.description' => 'nullable|string'
        ]);

        // Validate that debits equal credits
        $totalDebits = collect($request->entries)->sum('debit_amount');
        $totalCredits = collect($request->entries)->sum('credit_amount');

        if ($totalDebits != $totalCredits) {
            return back()->withErrors(['entries' => 'Total debits must equal total credits.']);
        }

        DB::transaction(function () use ($request) {
            // Generate reference number if not provided
            $referenceNumber = $request->reference_number;
            if (empty($referenceNumber)) {
                $referenceNumber = 'JE-' . date('Y') . '-' . str_pad((Journal::whereYear('created_at', date('Y'))->count() + 1), 6, '0', STR_PAD_LEFT);
            }

            $journal = Journal::create([
                'date' => $request->date,
                'reference_number' => $referenceNumber,
                'description' => $request->description,
                'status' => $request->status ?? 'draft',
                'total_debit' => collect($request->entries)->sum('debit_amount'),
                'total_credit' => collect($request->entries)->sum('credit_amount'),
                'is_balanced' => true,
                'created_by' => Auth::id()
            ]);

            foreach ($request->entries as $entry) {
                $debitAmount = floatval($entry['debit_amount'] ?? 0);
                $creditAmount = floatval($entry['credit_amount'] ?? 0);
                
                // Create debit entry if there's a debit amount
                if ($debitAmount > 0) {
                    JournalEntry::create([
                        'journal_id' => $journal->id,
                        'account_id' => $entry['account_id'],
                        'type' => 'debit',
                        'amount' => $debitAmount,
                        'description' => $entry['description'],
                        'created_by' => Auth::id()
                    ]);
                }
                
                // Create credit entry if there's a credit amount
                if ($creditAmount > 0) {
                    JournalEntry::create([
                        'journal_id' => $journal->id,
                        'account_id' => $entry['account_id'],
                        'type' => 'credit',
                        'amount' => $creditAmount,
                        'description' => $entry['description'],
                        'created_by' => Auth::id()
                    ]);
                }
            }
        });

        return redirect()->route('journals.index')->with('success', 'Journal entry created successfully.');
    }

    public function show(Journal $journal)
    {
        $journal->load(['entries.account']);
        return view('journals.show', compact('journal'));
    }

    public function edit(Journal $journal)
    {
        $journal->load(['entries.account']);
        $accounts = ChartOfAccount::where('is_active', true)->get();
        return view('journals.edit', compact('journal', 'accounts'));
    }

    public function update(Request $request, Journal $journal)
    {
        $request->validate([
            'journal_date' => 'required|date',
            'reference_number' => 'nullable|string|max:255',
            'description' => 'required|string',
            'entries' => 'required|array|min:2',
            'entries.*.account_id' => 'required|exists:chart_of_accounts,id',
            'entries.*.debit_amount' => 'nullable|numeric|min:0',
            'entries.*.credit_amount' => 'nullable|numeric|min:0',
            'entries.*.description' => 'nullable|string'
        ]);

        // Validate that debits equal credits
        $totalDebits = collect($request->entries)->sum('debit_amount');
        $totalCredits = collect($request->entries)->sum('credit_amount');

        if ($totalDebits != $totalCredits) {
            return back()->withErrors(['entries' => 'Total debits must equal total credits.']);
        }

        DB::transaction(function () use ($request, $journal) {
            $journal->update([
                'journal_date' => $request->journal_date,
                'reference_number' => $request->reference_number,
                'description' => $request->description,
                'total_amount' => collect($request->entries)->sum('debit_amount'),
                'updated_by' => Auth::id()
            ]);

            // Delete existing entries and create new ones
            $journal->entries()->delete();

            foreach ($request->entries as $entry) {
                JournalEntry::create([
                    'journal_id' => $journal->id,
                    'chart_of_account_id' => $entry['account_id'],
                    'debit_amount' => $entry['debit_amount'] ?? 0,
                    'credit_amount' => $entry['credit_amount'] ?? 0,
                    'description' => $entry['description'],
                    'created_by' => Auth::id()
                ]);
            }
        });

        return redirect()->route('journals.show', $journal)->with('success', 'Journal entry updated successfully.');
    }

    public function destroy(Journal $journal)
    {
        $journal->delete();
        return redirect()->route('journals.index')->with('success', 'Journal entry deleted successfully.');
    }
}
