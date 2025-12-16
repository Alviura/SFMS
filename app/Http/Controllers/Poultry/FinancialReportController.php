<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\ChartOfAccount;
use App\Models\Journal;
use App\Models\JournalEntry;
use App\Services\PoultryAccountingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FinancialReportController extends Controller
{
    protected PoultryAccountingService $accountingService;

    public function __construct(PoultryAccountingService $accountingService)
    {
        $this->accountingService = $accountingService;
    }

    /**
     * Display financial reports dashboard
     */
    public function index()
    {
        return view('poultry.reports.financial.index');
    }

    /**
     * Generate Trial Balance
     */
    public function trialBalance(Request $request)
    {
        $request->validate([
            'as_of_date' => 'nullable|date',
        ]);

        $asOfDate = $request->input('as_of_date', now()->format('Y-m-d'));
        
        // Get all PFMS accounts with balances
        $accounts = ChartOfAccount::where('is_pfms_account', true)
            ->orderBy('account_type')
            ->orderBy('account_code')
            ->get()
            ->map(function ($account) use ($asOfDate) {
                $balance = $this->accountingService->getAccountBalance($account->id, $asOfDate);
                return [
                    'account' => $account,
                    'debit' => $balance > 0 && in_array($account->account_type, ['asset', 'expense']) ? $balance : 
                              ($balance < 0 && in_array($account->account_type, ['liability', 'equity', 'revenue']) ? abs($balance) : 0),
                    'credit' => $balance > 0 && in_array($account->account_type, ['liability', 'equity', 'revenue']) ? $balance : 
                               ($balance < 0 && in_array($account->account_type, ['asset', 'expense']) ? abs($balance) : 0),
                    'balance' => $balance,
                ];
            })
            ->filter(function ($item) {
                return $item['debit'] != 0 || $item['credit'] != 0;
            });

        $totalDebits = $accounts->sum('debit');
        $totalCredits = $accounts->sum('credit');
        $difference = $totalDebits - $totalCredits;

        return view('poultry.reports.financial.trial-balance', compact(
            'accounts',
            'totalDebits',
            'totalCredits',
            'difference',
            'asOfDate'
        ));
    }

    /**
     * Generate Income Statement (Profit & Loss)
     */
    public function incomeStatement(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        // Get revenue accounts
        $revenueAccounts = $this->getAccountBalancesByType('revenue', $startDate, $endDate);
        $totalRevenue = $revenueAccounts->sum('balance');

        // Get expense accounts (Cost of Goods Sold)
        $cogsAccounts = $this->getAccountBalancesByCategory('cogs', $startDate, $endDate);
        $totalCOGS = $cogsAccounts->sum('balance');

        // Gross Profit
        $grossProfit = $totalRevenue - $totalCOGS;

        // Operating Expenses
        $operatingExpenses = $this->getAccountBalancesByCategory('operating', $startDate, $endDate);
        $totalOperatingExpenses = $operatingExpenses->sum('balance');

        // Operating Income
        $operatingIncome = $grossProfit - $totalOperatingExpenses;

        // Other Income/Expenses
        $otherIncome = $this->getAccountBalancesByCategory('other_income', $startDate, $endDate);
        $otherExpenses = $this->getAccountBalancesByCategory('other_expense', $startDate, $endDate);
        $totalOtherIncome = $otherIncome->sum('balance');
        $totalOtherExpenses = $otherExpenses->sum('balance');

        // Net Income
        $netIncome = $operatingIncome + $totalOtherIncome - $totalOtherExpenses;

        return view('poultry.reports.financial.income-statement', compact(
            'revenueAccounts',
            'totalRevenue',
            'cogsAccounts',
            'totalCOGS',
            'grossProfit',
            'operatingExpenses',
            'totalOperatingExpenses',
            'operatingIncome',
            'otherIncome',
            'otherExpenses',
            'totalOtherIncome',
            'totalOtherExpenses',
            'netIncome',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Generate Balance Sheet
     */
    public function balanceSheet(Request $request)
    {
        $request->validate([
            'as_of_date' => 'nullable|date',
        ]);

        $asOfDate = $request->input('as_of_date', now()->format('Y-m-d'));

        // Assets
        $currentAssets = $this->getAccountBalancesByCategory('current_asset', null, $asOfDate);
        $fixedAssets = $this->getAccountBalancesByCategory('fixed_asset', null, $asOfDate);
        $totalCurrentAssets = $currentAssets->sum('balance');
        $totalFixedAssets = $fixedAssets->sum('balance');
        $totalAssets = $totalCurrentAssets + $totalFixedAssets;

        // Liabilities
        $currentLiabilities = $this->getAccountBalancesByCategory('current_liability', null, $asOfDate);
        $longTermLiabilities = $this->getAccountBalancesByCategory('long_term_liability', null, $asOfDate);
        $totalCurrentLiabilities = $currentLiabilities->sum('balance');
        $totalLongTermLiabilities = $longTermLiabilities->sum('balance');
        $totalLiabilities = $totalCurrentLiabilities + $totalLongTermLiabilities;

        // Equity
        $equityAccounts = $this->getAccountBalancesByType('equity', null, $asOfDate);
        $totalEquity = $equityAccounts->sum('balance');

        // Calculate retained earnings (net income for period)
        $retainedEarnings = $this->calculateRetainedEarnings($asOfDate);
        $totalEquityWithEarnings = $totalEquity + $retainedEarnings;

        $totalLiabilitiesAndEquity = $totalLiabilities + $totalEquityWithEarnings;

        return view('poultry.reports.financial.balance-sheet', compact(
            'currentAssets',
            'fixedAssets',
            'totalCurrentAssets',
            'totalFixedAssets',
            'totalAssets',
            'currentLiabilities',
            'longTermLiabilities',
            'totalCurrentLiabilities',
            'totalLongTermLiabilities',
            'totalLiabilities',
            'equityAccounts',
            'totalEquity',
            'retainedEarnings',
            'totalEquityWithEarnings',
            'totalLiabilitiesAndEquity',
            'asOfDate'
        ));
    }

    /**
     * Generate Cash Flow Statement
     */
    public function cashFlow(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        // Operating Activities
        $operatingCashFlow = $this->calculateOperatingCashFlow($startDate, $endDate);

        // Investing Activities
        $investingCashFlow = $this->calculateInvestingCashFlow($startDate, $endDate);

        // Financing Activities
        $financingCashFlow = $this->calculateFinancingCashFlow($startDate, $endDate);

        // Net Change in Cash
        $netCashChange = $operatingCashFlow['net'] + $investingCashFlow['net'] + $financingCashFlow['net'];

        // Cash at beginning and end
        $cashAtBeginning = $this->getCashBalance($startDate, true);
        $cashAtEnd = $cashAtBeginning + $netCashChange;

        return view('poultry.reports.financial.cash-flow', compact(
            'operatingCashFlow',
            'investingCashFlow',
            'financingCashFlow',
            'netCashChange',
            'cashAtBeginning',
            'cashAtEnd',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Helper: Get account balances by type
     */
    protected function getAccountBalancesByType(string $type, ?string $startDate = null, ?string $endDate = null)
    {
        return ChartOfAccount::where('is_pfms_account', true)
            ->where('account_type', $type)
            ->orderBy('account_code')
            ->get()
            ->map(function ($account) use ($startDate, $endDate) {
                $balance = $this->calculateAccountBalance($account->id, $startDate, $endDate);
                return [
                    'account' => $account,
                    'balance' => abs($balance),
                ];
            })
            ->filter(fn($item) => $item['balance'] != 0);
    }

    /**
     * Helper: Get account balances by category
     */
    protected function getAccountBalancesByCategory(string $category, ?string $startDate = null, ?string $endDate = null)
    {
        return ChartOfAccount::where('is_pfms_account', true)
            ->where('pfms_category', $category)
            ->orderBy('account_code')
            ->get()
            ->map(function ($account) use ($startDate, $endDate) {
                $balance = $this->calculateAccountBalance($account->id, $startDate, $endDate);
                return [
                    'account' => $account,
                    'balance' => abs($balance),
                ];
            })
            ->filter(fn($item) => $item['balance'] != 0);
    }

    /**
     * Helper: Calculate account balance for period
     */
    protected function calculateAccountBalance(int $accountId, ?string $startDate, ?string $endDate)
    {
        $query = JournalEntry::where('account_id', $accountId);

        if ($startDate && $endDate) {
            $query->whereHas('journal', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('transaction_date', [$startDate, $endDate]);
            });
        } elseif ($endDate) {
            $query->whereHas('journal', function ($q) use ($endDate) {
                $q->where('transaction_date', '<=', $endDate);
            });
        }

        $debits = $query->sum('debit_amount');
        $credits = $query->sum('credit_amount');

        return $debits - $credits;
    }

    /**
     * Helper: Calculate retained earnings
     */
    protected function calculateRetainedEarnings(string $asOfDate)
    {
        // Revenue - Expenses up to the date
        $revenue = $this->calculateAccountBalance(
            ChartOfAccount::where('account_type', 'revenue')->pluck('id')->toArray(),
            null,
            $asOfDate
        );
        
        $expenses = $this->calculateAccountBalance(
            ChartOfAccount::where('account_type', 'expense')->pluck('id')->toArray(),
            null,
            $asOfDate
        );

        return abs($revenue) - abs($expenses);
    }

    /**
     * Helper: Calculate operating cash flow
     */
    protected function calculateOperatingCashFlow(string $startDate, string $endDate)
    {
        // Simplified calculation
        $cashReceipts = $this->getCashTransactions($startDate, $endDate, 'receipt');
        $cashPayments = $this->getCashTransactions($startDate, $endDate, 'payment');

        return [
            'receipts' => $cashReceipts,
            'payments' => $cashPayments,
            'net' => $cashReceipts - $cashPayments,
        ];
    }

    /**
     * Helper: Calculate investing cash flow
     */
    protected function calculateInvestingCashFlow(string $startDate, string $endDate)
    {
        // Asset purchases and sales
        return [
            'inflows' => 0,
            'outflows' => 0,
            'net' => 0,
        ];
    }

    /**
     * Helper: Calculate financing cash flow
     */
    protected function calculateFinancingCashFlow(string $startDate, string $endDate)
    {
        // Loans, equity, dividends
        return [
            'inflows' => 0,
            'outflows' => 0,
            'net' => 0,
        ];
    }

    /**
     * Helper: Get cash transactions
     */
    protected function getCashTransactions(string $startDate, string $endDate, string $type)
    {
        $cashAccount = ChartOfAccount::where('account_name', 'LIKE', '%Cash%')
            ->where('is_pfms_account', true)
            ->first();

        if (!$cashAccount) {
            return 0;
        }

        $entries = JournalEntry::where('account_id', $cashAccount->id)
            ->whereHas('journal', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('transaction_date', [$startDate, $endDate]);
            });

        return $type === 'receipt' 
            ? $entries->sum('debit_amount')
            : $entries->sum('credit_amount');
    }

    /**
     * Helper: Get cash balance
     */
    protected function getCashBalance(string $date, bool $before = false)
    {
        $cashAccount = ChartOfAccount::where('account_name', 'LIKE', '%Cash%')
            ->where('is_pfms_account', true)
            ->first();

        if (!$cashAccount) {
            return 0;
        }

        return $this->accountingService->getAccountBalance(
            $cashAccount->id,
            $before ? Carbon::parse($date)->subDay()->format('Y-m-d') : $date
        );
    }
}
