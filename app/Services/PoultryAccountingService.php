<?php

namespace App\Services;

use App\Models\ChartOfAccount;
use App\Models\Journal;
use App\Models\JournalEntry;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class PoultryAccountingService
{
    /**
     * Check if auto-posting is enabled
     */
    protected function isAutoPostingEnabled(): bool
    {
        return config('poultry_accounts.auto_posting.enabled', true);
    }

    /**
     * Check if a specific transaction type should auto-post
     */
    protected function shouldAutoPost(string $transactionType): bool
    {
        return config("poultry_accounts.auto_posting.post_on.{$transactionType}", false);
    }

    /**
     * Get account by code
     */
    protected function getAccount(string $accountCode): ?ChartOfAccount
    {
        return ChartOfAccount::where('account_code', $accountCode)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Create a journal entry
     */
    public function createJournalEntry(array $data): ?Journal
    {
        if (!$this->isAutoPostingEnabled()) {
            return null;
        }

        DB::beginTransaction();
        try {
            // Create journal
            $journal = Journal::create([
                'journal_date' => $data['date'] ?? now(),
                'reference_number' => $data['reference'] ?? $this->generateReferenceNumber(),
                'description' => $data['description'] ?? '',
                'journal_type' => $data['type'] ?? 'general',
                'source_type' => $data['source_type'] ?? null,
                'source_id' => $data['source_id'] ?? null,
                'status' => 'posted',
                'created_by' => Auth::id(),
            ]);

            // Create journal entries (debit and credit)
            if (isset($data['entries'])) {
                foreach ($data['entries'] as $entry) {
                    $account = $this->getAccount($entry['account_code']);
                    
                    if (!$account) {
                        throw new Exception("Account not found: {$entry['account_code']}");
                    }

                    JournalEntry::create([
                        'journal_id' => $journal->id,
                        'account_id' => $account->id,
                        'type' => $entry['type'], // 'debit' or 'credit'
                        'amount' => $entry['amount'],
                        'description' => $entry['description'] ?? $data['description'],
                        'created_by' => Auth::id(),
                    ]);

                    // Update account balance
                    $this->updateAccountBalance($account, $entry['type'], $entry['amount']);
                }
            }

            DB::commit();
            
            Log::info('Journal entry created', [
                'journal_id' => $journal->id,
                'reference' => $journal->reference_number,
            ]);

            return $journal;
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Failed to create journal entry', [
                'error' => $e->getMessage(),
                'data' => $data,
            ]);
            throw $e;
        }
    }

    /**
     * Update account balance
     */
    protected function updateAccountBalance(ChartOfAccount $account, string $type, float $amount): void
    {
        // For assets and expenses: debit increases, credit decreases
        // For liabilities, equity, and income: credit increases, debit decreases
        
        if (in_array($account->type, ['asset', 'expense'])) {
            if ($type === 'debit') {
                $account->current_balance += $amount;
            } else {
                $account->current_balance -= $amount;
            }
        } else {
            if ($type === 'credit') {
                $account->current_balance += $amount;
            } else {
                $account->current_balance -= $amount;
            }
        }

        $account->save();
    }

    /**
     * Generate reference number
     */
    protected function generateReferenceNumber(): string
    {
        return 'JE-' . date('Ymd') . '-' . str_pad(Journal::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Replace placeholders in description
     */
    protected function replacePlaceholders(string $template, array $data): string
    {
        foreach ($data as $key => $value) {
            $template = str_replace("{{$key}}", $value, $template);
        }
        return $template;
    }

    // ==================== SPECIFIC TRANSACTION POSTINGS ====================

    /**
     * Post batch creation to GL
     */
    public function postBatchCreation($batch, float $chickCost): ?Journal
    {
        if (!$this->shouldAutoPost('batch_created')) {
            return null;
        }

        $mapping = config('poultry_accounts.transaction_mappings.batch_created');
        $description = $this->replacePlaceholders($mapping['description'], [
            'batch_number' => $batch->batch_number,
        ]);

        return $this->createJournalEntry([
            'date' => $batch->start_date,
            'reference' => "BATCH-{$batch->batch_number}",
            'description' => $description,
            'type' => 'inventory',
            'source_type' => 'PoultryBatch',
            'source_id' => $batch->id,
            'entries' => [
                [
                    'account_code' => $mapping['debit'],
                    'type' => 'debit',
                    'amount' => $chickCost,
                    'description' => $description,
                ],
                [
                    'account_code' => $mapping['credit'],
                    'type' => 'credit',
                    'amount' => $chickCost,
                    'description' => $description,
                ],
            ],
        ]);
    }

    /**
     * Post feed issuance to GL
     */
    public function postFeedIssuance($feedIssuance): ?Journal
    {
        if (!$this->shouldAutoPost('feed_issued')) {
            return null;
        }

        $mapping = config('poultry_accounts.transaction_mappings.feed_issued');
        $description = $this->replacePlaceholders($mapping['description'], [
            'batch_number' => $feedIssuance->batch->batch_number ?? 'N/A',
        ]);

        $totalCost = $feedIssuance->quantity * $feedIssuance->unit_cost;

        return $this->createJournalEntry([
            'date' => $feedIssuance->issue_date,
            'reference' => "FEED-{$feedIssuance->id}",
            'description' => $description,
            'type' => 'inventory',
            'source_type' => 'FeedIssuance',
            'source_id' => $feedIssuance->id,
            'entries' => [
                [
                    'account_code' => $mapping['debit'], // Feed Cost
                    'type' => 'debit',
                    'amount' => $totalCost,
                    'description' => $description,
                ],
                [
                    'account_code' => $mapping['credit'], // Feed Inventory
                    'type' => 'credit',
                    'amount' => $totalCost,
                    'description' => $description,
                ],
            ],
        ]);
    }

    /**
     * Post invoice (sales) to GL
     */
    public function postInvoice($invoice): ?Journal
    {
        if (!$this->shouldAutoPost('sales_recorded')) {
            return null;
        }

        // Determine revenue account based on product type
        $revenueAccount = $this->determineRevenueAccount($invoice->order);
        
        $description = "Sale to {$invoice->customer->name} - Invoice {$invoice->invoice_number}";

        return $this->createJournalEntry([
            'date' => $invoice->invoice_date,
            'reference' => $invoice->invoice_number,
            'description' => $description,
            'type' => 'sales',
            'source_type' => 'PoultryInvoice',
            'source_id' => $invoice->id,
            'entries' => [
                [
                    'account_code' => '1100', // Accounts Receivable
                    'type' => 'debit',
                    'amount' => $invoice->total_amount,
                    'description' => $description,
                ],
                [
                    'account_code' => $revenueAccount,
                    'type' => 'credit',
                    'amount' => $invoice->total_amount,
                    'description' => $description,
                ],
            ],
        ]);
    }

    /**
     * Determine revenue account based on product type
     */
    protected function determineRevenueAccount($order): string
    {
        // Default to egg sales
        $revenueAccount = config('poultry_accounts.accounts.income.egg_sales');
        
        if ($order && $order->items) {
            $firstItem = $order->items->first();
            if ($firstItem && $firstItem->inventory) {
                switch ($firstItem->inventory->item_type) {
                    case 'eggs':
                        $revenueAccount = config('poultry_accounts.accounts.income.egg_sales');
                        break;
                    case 'meat':
                        $revenueAccount = config('poultry_accounts.accounts.income.live_bird_sales');
                        break;
                    case 'processed':
                        $revenueAccount = config('poultry_accounts.accounts.income.processed_meat_sales');
                        break;
                    default:
                        $revenueAccount = config('poultry_accounts.accounts.income.egg_sales');
                }
            }
        }
        
        return $revenueAccount;
    }

    /**
     * Post payment to GL
     */
    public function postPayment($payment): ?Journal
    {
        if (!$this->shouldAutoPost('payment_received')) {
            return null;
        }

        $description = $this->replacePlaceholders(
            config('poultry_accounts.transaction_mappings.payment_received.description'),
            [
                'customer_name' => $payment->invoice->customer->name,
                'invoice_number' => $payment->invoice->invoice_number,
            ]
        );

        // Determine if cash or bank based on payment method
        $cashBankAccount = in_array($payment->payment_method, ['cash']) ? '1050' : '1000';

        return $this->createJournalEntry([
            'date' => $payment->payment_date,
            'reference' => $payment->reference_number ?? "PAY-{$payment->id}",
            'description' => $description,
            'type' => 'receipt',
            'source_type' => 'PoultryPayment',
            'source_id' => $payment->id,
            'entries' => [
                [
                    'account_code' => $cashBankAccount, // Cash/Bank
                    'type' => 'debit',
                    'amount' => $payment->amount,
                    'description' => $description,
                ],
                [
                    'account_code' => '1100', // Accounts Receivable
                    'type' => 'credit',
                    'amount' => $payment->amount,
                    'description' => $description,
                ],
            ],
        ]);
    }

    /**
     * Post batch costs to GL
     */
    public function postBatchCost($batchCost): ?Journal
    {
        $costTypeMapping = [
            'feed' => config('poultry_accounts.accounts.cost_of_sales.feed_cost'),
            'medication' => config('poultry_accounts.accounts.cost_of_sales.medication_cost'),
            'labor' => config('poultry_accounts.accounts.operating_expenses.labor'),
            'utilities' => config('poultry_accounts.accounts.operating_expenses.utilities'),
            'other' => config('poultry_accounts.accounts.cost_of_sales.feed_cost'),
        ];

        $expenseAccount = $costTypeMapping[$batchCost->cost_type] ?? $costTypeMapping['other'];
        $description = "Batch {$batchCost->batch->batch_number} - {$batchCost->cost_type} cost: {$batchCost->description}";

        return $this->createJournalEntry([
            'date' => $batchCost->cost_date,
            'reference' => "COST-{$batchCost->id}",
            'description' => $description,
            'type' => 'expense',
            'source_type' => 'BatchCost',
            'source_id' => $batchCost->id,
            'entries' => [
                [
                    'account_code' => $expenseAccount,
                    'type' => 'debit',
                    'amount' => $batchCost->amount,
                    'description' => $description,
                ],
                [
                    'account_code' => '1000', // Cash/Bank (assuming paid)
                    'type' => 'credit',
                    'amount' => $batchCost->amount,
                    'description' => $description,
                ],
            ],
        ]);
    }

    /**
     * Post mortality to GL
     */
    public function postMortality($batch, int $mortalityCount, float $costPerBird): ?Journal
    {
        if (!$this->shouldAutoPost('mortality_recorded')) {
            return null;
        }

        $mapping = config('poultry_accounts.transaction_mappings.mortality_recorded');
        $totalCost = $mortalityCount * $costPerBird;
        
        $description = $this->replacePlaceholders($mapping['description'], [
            'count' => $mortalityCount,
            'batch_number' => $batch->batch_number,
        ]);

        return $this->createJournalEntry([
            'date' => now(),
            'reference' => "MORT-{$batch->batch_number}-" . date('Ymd'),
            'description' => $description,
            'type' => 'adjustment',
            'source_type' => 'PoultryBatch',
            'source_id' => $batch->id,
            'entries' => [
                [
                    'account_code' => $mapping['debit'], // Mortality Cost
                    'type' => 'debit',
                    'amount' => $totalCost,
                    'description' => $description,
                ],
                [
                    'account_code' => $mapping['credit'], // Live Birds Inventory
                    'type' => 'credit',
                    'amount' => $totalCost,
                    'description' => $description,
                ],
            ],
        ]);
    }

    /**
     * Reverse a journal entry
     */
    public function reverseJournalEntry(Journal $journal, string $reason): ?Journal
    {
        DB::beginTransaction();
        try {
            // Create reversing entry
            $reversingJournal = Journal::create([
                'journal_date' => now(),
                'reference_number' => 'REV-' . $journal->reference_number,
                'description' => "REVERSAL: {$journal->description} - Reason: {$reason}",
                'journal_type' => 'reversal',
                'source_type' => $journal->source_type,
                'source_id' => $journal->source_id,
                'status' => 'posted',
                'created_by' => Auth::id(),
            ]);

            // Reverse all entries
            foreach ($journal->entries as $entry) {
                $reversedType = $entry->type === 'debit' ? 'credit' : 'debit';
                
                JournalEntry::create([
                    'journal_id' => $reversingJournal->id,
                    'account_id' => $entry->account_id,
                    'type' => $reversedType,
                    'amount' => $entry->amount,
                    'description' => "REVERSAL: {$entry->description}",
                    'created_by' => Auth::id(),
                ]);

                // Update account balance
                $this->updateAccountBalance($entry->account, $reversedType, $entry->amount);
            }

            // Mark original journal as reversed
            $journal->update(['status' => 'reversed']);

            DB::commit();
            return $reversingJournal;
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Failed to reverse journal entry', [
                'journal_id' => $journal->id,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }
}
